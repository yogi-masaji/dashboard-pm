<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use Illuminate\Support\Facades\Redirect;
use App\Models\Kantong; // Pastikan model Kantong di-import
use App\Models\AccessKantong; // Pastikan model AccessKantong di-import
use App\Models\TaskV2; // Mengganti Task dengan TaskV2
use App\Models\ItemEntry;
use App\Models\ItemAsset;
use App\Models\ItemExit;
use App\Models\ItemAdmin;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule; // Import Rule
use Illuminate\Support\Str;      // NEW: Import Str untuk generate random string
use Illuminate\Support\Facades\DB; // NEW: Import DB untuk transaction
use App\Models\User; // DITAMBAHKAN: Import model User

// NEW: Tambahkan model dan fasad yang diperlukan untuk membuat board
use App\Models\Board;
use App\Models\Division;
use Illuminate\Support\Facades\Auth;


class ProjectController extends Controller
{
    // METHOD BARU: Untuk menampilkan form addproject dan mengirim data user
    public function create()
    {
        // Mengambil semua user untuk ditampilkan di dropdown helper
        // Anda bisa filter user berdasarkan role jika perlu, contoh: User::whereIn('role', ['Staff', 'Operation'])->get();
        $users = User::all();

        // [MODIFIKASI] Mengambil daftar bidang usaha yang unik dari database
        $defaultUsaha = ['Mall', 'Office', 'Pelabuhan', 'Hotel', 'Apartemen', 'Bandara', 'Others'];
        $dbUsaha = Project::select('bidang_usaha')
            ->distinct()
            ->whereNotNull('bidang_usaha')
            ->where('bidang_usaha', '!=', '')
            ->pluck('bidang_usaha')
            ->toArray();

        // Gabungkan daftar default dengan yang ada di DB, buat unik, dan urutkan
        $bidangUsahaOptions = collect($defaultUsaha)->merge($dbUsaha)->unique()->sort()->values();

        // Kirim data users dan bidangUsahaOptions ke view
        return view('addproject', compact('users', 'bidangUsahaOptions'));
    }


    public function newProject(Request $request)
    {
        $request->validate([
            'project_name' => 'required|string|max:255',
            'project_code' => 'nullable|string|max:255|unique:p_project,project_code',
            'perusahaan' => 'nullable|string|max:255',
            'legal' => 'nullable|string|max:255',
            'pic' => 'nullable|string|max:255',
            'pic_ops' => 'nullable|string|max:255',
            // 'pic_it' => 'nullable|string|max:255', // HAPUS INI
            'pic_it' => 'nullable|array|max:1', // UBAH KE INI
            'pic_it.*' => 'exists:users,id', // TAMBAHKAN INI
            'bidang_usaha' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'notes' => 'nullable|string',
            'technology' => 'nullable|string',
            'targetliveproject' => 'nullable|date',
            'sistem_operasional' => 'nullable|string|max:255',
            'cashflow' => 'nullable|string|max:255',
            'jenis_kerjasama' => 'nullable|string|max:255',
            'status_asset' => 'nullable|string|max:255',
            'project_category' => 'nullable|string|max:255',
            'model_parkir' => 'nullable|string|max:255',
            'helpers' => 'nullable|array|max:3', // DITAMBAHKAN: validasi untuk helper, maks 3
            'helpers.*' => 'exists:users,id', // DITAMBAHKAN: memastikan setiap value helper adalah id user yang valid
        ]);

        // Logic to generate id_por_ir
        $today = Carbon::today();
        $lastProjectToday = Project::whereDate('created_at', $today)
            ->orderBy('id_por_ir', 'desc')
            ->first();

        $sequence = 1;
        if ($lastProjectToday && $lastProjectToday->id_por_ir) {
            $lastSequence = (int) $lastProjectToday->id_por_ir;
            $sequence = $lastSequence + 1;
        }
        $newIdPorIr = str_pad($sequence, 3, '0', STR_PAD_LEFT);

        // Logic to auto-generate project_code if empty
        $projectCode = $request->project_code;
        if (empty($projectCode)) {
            do {
                $projectCode = strtoupper(Str::random(5));
            } while (Project::where('project_code', $projectCode)->exists());
        }

        $project = Project::create([
            'id_por_ir' => $newIdPorIr,
            'project_name' => $request->project_name,
            'project_code' => $projectCode,
            'perusahaan' => $request->perusahaan,
            'legal' => $request->legal,
            'pic' => $request->pic,
            'pic_ops' => $request->pic_ops,
            'pic_it' => $request->pic_it, // Ini sudah benar, akan menyimpan array
            'bidang_usaha' => $request->bidang_usaha,
            'alamat' => $request->alamat,
            'target_live_project' => $request->targetliveproject,
            'sistem_operasional' => $request->sistem_operasional,
            'cashflow' => $request->cashflow,
            'jenis_kerjasama' => $request->jenis_kerjasama,
            'status_asset' => $request->status_asset,
            'project_category' => $request->project_category,
            'model_parkir' => $request->model_parkir,
            'notes' => $request->notes,
            'technology' => $request->technology,
            'helpers' => $request->helpers, // DITAMBAHKAN: Menyimpan data helper
            'status' => 'New Project',
        ]);

        // NEW: Automatically create a board for this project
        $divisions = Division::all();

        $defaultLabels = [
            ['id' => 'label-' . Str::uuid(), 'name' => 'Enhancement', 'color' => '#3b82f6'],
            ['id' => 'label-' . Str::uuid(), 'name' => 'Documentation', 'color' => '#8b5cf6'],
            ['id' => 'label-' . Str::uuid(), 'name' => 'Bug', 'color' => '#ef4444'],
            ['id' => 'label-' . Str::uuid(), 'name' => 'Feature', 'color' => '#10b981']
        ];

        // [BARU] Menambahkan daftar unit default saat board dibuat
        $defaultUnits = ['pcs', 'time', 'set', 'meter', 'unit', 'titik', 'pkg'];

        $boardData = [
            'divisions' => [],
            'timeline' => [],
            'labels' => $defaultLabels,
            'units' => $defaultUnits, // Menyimpan daftar unit
            // [MODIFIKASI] Simpan target_live_project ke data board
            'target_live_project' => $request->targetliveproject,
        ];

        foreach ($divisions as $division) {
            $boardData['divisions'][] = [
                'id_division' => $division->id_division,
                'division' => $division->division,
                'lists' => [
                    ['id' => "list-" . Str::uuid(), 'title' => 'To Do', 'cards' => []],
                    ['id' => "list-" . Str::uuid(), 'title' => 'In Progress', 'cards' => []],
                    ['id' => "list-" . Str::uuid(), 'title' => 'Done', 'cards' => []],
                ],
            ];
        }

        Board::create([
            'name' => $project->project_name, // Menggunakan nama proyek sebagai nama board
            'created_by' => Auth::id(),
            'data' => $boardData,
        ]);
        // END OF NEW LOGIC

        return redirect()->route('project.addaccess', ['project_code' => $project->project_code]);
    }

    public function addAccess($project_code)
    {
        $project = Project::where('project_code', $project_code)->firstOrFail();
        return view('addaccess', compact('project'));
    }

    public function storeAccess(Request $request, $project_code)
    {
        $request->validate([
            'pm_quantity.*' => 'required|integer|min:1',
            'pk_quantity.*' => 'required|integer|min:1',
        ]);

        // [MODIFIKASI] Kalkulasi dipisah untuk Fastlane dan non-Fastlane
        $pm_types = $request->input('pm_vehicle_type', []);
        $pm_qtys = $request->input('pm_quantity', []);
        $pk_types = $request->input('pk_vehicle_type', []);
        $pk_qtys = $request->input('pk_quantity', []);

        $total_pm_std = 0; // Total PM standar (non-fastlane)
        $total_pk_std = 0; // Total PK standar (non-fastlane)
        $total_fastlane = 0;

        // Hitung PM
        foreach ($pm_types as $index => $type) {
            $qty = (int)($pm_qtys[$index] ?? 0);
            if ($type === 'Fastlane') {
                $total_fastlane += $qty;
            } else {
                $total_pm_std += $qty;
            }
        }

        // Hitung PK
        foreach ($pk_types as $index => $type) {
            $qty = (int)($pk_qtys[$index] ?? 0);
            if ($type === 'Fastlane') {
                $total_fastlane += $qty;
            } else {
                $total_pk_std += $qty;
            }
        }

        $add_fastlane = $total_fastlane > 0 ? 1 : 0;
        // [AKHIR MODIFIKASI]

        return redirect()->route('additem', [
            'project_code' => $project_code,
            'total_pm' => $total_pm_std, // [DIUBAH] Kirim total standar
            'total_pk' => $total_pk_std, // [DIUBAH] Kirim total standar
            'add_fastlane' => $add_fastlane,
            'total_fastlane' => $total_fastlane
        ]);
    }


    public function displayProjects(Request $request)
    {
        $projects = Project::all();

        // [MODIFIKASI] Blok ini diubah total untuk mengambil tanggal submission
        // 1. Ambil tanggal pembuatan project, di-key berdasarkan project_code
        $projectDates = Project::pluck('created_at', 'project_code');

        // 2. Ambil tanggal item paling awal untuk setiap versi > 1
        $itemDates = collect()
            ->merge(ItemEntry::select('project_code', 'submission_version', DB::raw('MIN(created_at) as first_date'))->where('submission_version', '>', 1)->groupBy('project_code', 'submission_version')->get())
            ->merge(ItemExit::select('project_code', 'submission_version', DB::raw('MIN(created_at) as first_date'))->where('submission_version', '>', 1)->groupBy('project_code', 'submission_version')->get())
            ->merge(ItemAdmin::select('project_code', 'submission_version', DB::raw('MIN(created_at) as first_date'))->where('submission_version', '>', 1)->groupBy('project_code', 'submission_version')->get())
            ->merge(ItemAsset::select('project_code', 'submission_version', DB::raw('MIN(created_at) as first_date'))->where('submission_version', '>', 1)->groupBy('project_code', 'submission_version')->get())
            ->unique(function ($item) {
                return $item->project_code . $item->submission_version;
            })
            ->filter()
            ->keyBy(function ($item) {
                // Buat key unik: "KODEPROYEK_VERSI"
                return $item->project_code . '_' . $item->submission_version;
            });

        // 3. Ambil semua pasangan (project_code, submission_version) yang unik
        $versionsByProject = collect()
            ->merge(ItemEntry::select('project_code', 'submission_version')->distinct()->get())
            ->merge(ItemExit::select('project_code', 'submission_version')->distinct()->get())
            ->merge(ItemAdmin::select('project_code', 'submission_version')->distinct()->get())
            ->merge(ItemAsset::select('project_code', 'submission_version')->distinct()->get())
            ->unique(function ($item) {
                if (isset($item) && isset($item['project_code']) && isset($item['submission_version'])) {
                    return $item['project_code'] . $item['submission_version'];
                }
                return rand(); // Fallback
            })
            ->filter(function ($item) {
                return isset($item) && isset($item['project_code']) && isset($item['submission_version']);
            })
            ->groupBy('project_code');

        // 4. Gabungkan data untuk setiap project
        foreach ($projects as $project) {
            $projectCode = $project->project_code;
            $projectVersions = $versionsByProject->get($projectCode, collect());

            $versionDetails = $projectVersions->map(function ($versionItem) use ($projectCode, $projectDates, $itemDates) {
                $version = $versionItem->submission_version;
                $date = null;

                if ($version == 1) {
                    // Versi 1 selalu menggunakan tanggal pembuatan project
                    $date = $projectDates->get($projectCode);
                } else {
                    // Versi > 1 menggunakan tanggal item paling awal
                    $itemDate = $itemDates->get($projectCode . '_' . $version);
                    // Fallback ke tanggal project jika (karena alasan aneh) tanggal item tidak ada
                    $date = $itemDate ? $itemDate->first_date : $projectDates->get($projectCode);
                }

                // Format tanggal ke Y-m-d agar mudah diparsing oleh JavaScript
                $formattedDate = $date ? Carbon::parse($date)->format('Y-m-d') : null;

                return [
                    'version' => $version,
                    'submission_date' => $formattedDate, // Kirim tanggal yang sudah diformat
                ];
            })->sortBy('version')->values(); // Urutkan berdasarkan versi

            $project->submission_versions = $versionDetails; // Tetapkan data baru
        }
        // [AKHIR MODIFIKASI]

        return view('projects', compact('projects'));
    }

    public function edit($project_code)
    {
        $project = Project::where('project_code', $project_code)->firstOrFail();
        $users = User::all(); // DITAMBAHKAN: Mengambil semua user

        // [MODIFIKASI] TAMBAHKAN LOGIKA YANG SAMA DI SINI
        $defaultUsaha = ['Mall', 'Office', 'Pelabuhan', 'Hotel', 'Apartemen', 'Bandara', 'Others'];
        $dbUsaha = Project::select('bidang_usaha')
            ->distinct()
            ->whereNotNull('bidang_usaha')
            ->where('bidang_usaha', '!=', '')
            ->pluck('bidang_usaha')
            ->toArray();

        $bidangUsahaOptions = collect($defaultUsaha)->merge($dbUsaha)->unique()->sort()->values();

        return view('editproject', compact('project', 'users', 'bidangUsahaOptions')); // DITAMBAHKAN: Mengirim data bidangUsahaOptions ke view
    }

    public function update(Request $request, $project_code)
    {
        $project = Project::where('project_code', $project_code)->firstOrFail();

        $request->validate([
            'project_name' => 'required|string|max:255',
            'project_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('p_project')->ignore($project->project_code, 'project_code'),
            ],
            'perusahaan' => 'nullable|string|max:255',
            'legal' => 'nullable|string|max:255',
            'pic' => 'nullable|string|max:255',
            'pic_ops' => 'nullable|string|max:255',
            // 'pic_it' => 'nullable|string|max:255', // HAPUS INI
            'pic_it' => 'nullable|array|max:1', // UBAH KE INI
            'pic_it.*' => 'exists:users,id', // TAMBAHKAN INI
            'bidang_usaha' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'targetliveproject' => 'nullable|date',
            'notes' => 'nullable|string',
            'technology' => 'nullable|string',
            'sistem_operasional' => 'nullable|string|max:255',
            'cashflow' => 'nullable|string|max:255',
            'jenis_kerjasama' => 'nullable|string|max:255',
            'status_asset' => 'nullable|string|max:255',
            'project_category' => 'nullable|string|max:255',
            'model_parkir' => 'nullable|string|max:255',
            'helpers' => 'nullable|array|max:3', // DITAMBAHKAN: validasi untuk helper
            'helpers.*' => 'exists:users,id',   // DITAMBAHKAN: validasi untuk helper
        ]);

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        try {
            DB::transaction(function () use ($request, $project) {
                $oldProjectCode = $project->project_code;
                $newProjectCode = $request->project_code;

                // [MODIFIKASI] Simpan nama proyek lama sebelum diupdate
                $oldProjectName = $project->project_name;

                $project->update([
                    'project_name' => $request->project_name,
                    'project_code' => $newProjectCode,
                    'perusahaan' => $request->perusahaan,
                    'legal' => $request->legal,
                    'pic' => $request->pic,
                    'pic_ops' => $request->pic_ops,
                    'pic_it' => $request->pic_it, // Ini sudah benar, akan menyimpan array
                    'helpers' => $request->helpers, // DITAMBAHKAN: Menyimpan data helper
                    'bidang_usaha' => $request->bidang_usaha,
                    'alamat' => $request->alamat,
                    'target_live_project' => $request->targetliveproject,
                    'sistem_operasional' => $request->sistem_operasional,
                    'cashflow' => $request->cashflow,
                    'notes' => $request->notes,
                    'technology' => $request->technology,
                    'jenis_kerjasama' => $request->jenis_kerjasama,
                    'status_asset' => $request->status_asset,
                    'project_category' => $request->project_category,
                    'model_parkir' => $request->model_parkir,
                ]);

                // [MODIFIKASI] Update juga data di board yang bersangkutan
                $board = Board::where('name', $oldProjectName)->first();
                if ($board) {
                    $boardData = $board->data;
                    $boardData['target_live_project'] = $request->targetliveproject;
                    $board->update([
                        'name' => $request->project_name, // Update nama board jika nama proyek berubah
                        'data' => $boardData
                    ]);
                }

                if ($newProjectCode !== $oldProjectCode) {
                    TaskV2::where('project_code', $oldProjectCode)->update(['project_code' => $newProjectCode]);
                    ItemEntry::where('project_code', $oldProjectCode)->update(['project_code' => $newProjectCode]);
                    ItemExit::where('project_code', $oldProjectCode)->update(['project_code' => $newProjectCode]);
                    ItemAdmin::where('project_code', $oldProjectCode)->update(['project_code' => $newProjectCode]);
                    Kantong::where('project_code', $oldProjectCode)->update(['project_code' => $newProjectCode]);
                    AccessKantong::where('project_code', $oldProjectCode)->update(['project_code' => $newProjectCode]);
                }
            });

            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            return redirect()->route('projects')->with('success', "Project '{$request->project_name}' ({$request->project_code}) has been updated successfully.");
        } catch (\Exception $e) {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            return redirect()->back()->with('error', 'Failed to update project. Error: ' . $e->getMessage())->withInput();
        }
    }


    public function Index()
    {

        $projects = Project::all();
        $tasks = TaskV2::whereIn('project_code', $projects->pluck('project_code'))->get();

        foreach ($projects as $p) {
            $TasksProject = $tasks->where('project_code', $p->project_code);
            $countTasksProject = $TasksProject->count();
            // [DIUBAH] Menambahkan 'Terpasang' ke status selesai
            $countFinishedTasksProject = $TasksProject->whereIn('status', ['Aktif', 'Terpasang', 'Tidak Pakai'])->count();
            $totalprogress = $countTasksProject > 0 ? ($countFinishedTasksProject / $countTasksProject) * 100 : 0;

            $newDate = $p->created_at->addDays(7);
            $today = now();

            if ($countTasksProject > 0 && $totalprogress == 100) {
                $p->status = 'Finished';
            } else {
                if ($today <= $newDate) {
                    $p->status = 'New Project';
                } else {
                    $p->status = 'On-going';
                }
            }

            $p->save();
        }

        // === Data lain untuk view ===
        $kantongs = Kantong::all();
        $accessData = AccessKantong::all();

        $itemEntries = ItemEntry::whereIn('project_code', $projects->pluck('project_code'))->get();
        $itemExits = ItemExit::whereIn('project_code', $projects->pluck('project_code'))->get();
        $itemAdmins = ItemAdmin::whereIn('project_code', $projects->pluck('project_code'))->get();

        // [DIHAPUS] Baris ini tidak lagi diperlukan karena kita ingin memproses semua proyek
        // $ongoingProjects = Project::whereIn('status', ['On-going', 'New Project'])->get();

        // [MODIFIKASI] Logika untuk menghitung bidang usaha secara dinamis
        // Hanya hitung proyek yang "On-going" atau "New Project"
        $activeProjects = $projects->whereIn('status', ['On-going', 'New Project']);

        // 1. Tentukan daftar default yang *harus* ada, sesuai permintaan Anda
        $defaultUsaha = ['Mall', 'Office', 'Pelabuhan', 'Hotel', 'Apartemen', 'Bandara', 'Others'];

        // 2. Buat template dengan hitungan 0
        $defaultCounts = collect($defaultUsaha)->mapWithKeys(fn($item) => [$item => 0]);

        // 3. Dapatkan hitungan aktual dari database
        $dbCounts = $activeProjects
            ->whereNotNull('bidang_usaha')
            ->where('bidang_usaha', '!=', '')
            ->groupBy('bidang_usaha')
            ->map(function ($group) {
                return $group->count();
            });

        // 4. Gabungkan template default dengan hitungan aktual
        // Ini akan memastikan default selalu ada (bisa 0) dan item baru (spt "Rumah Sakit") juga ditambahkan
        $bidangUsahaCounts = $defaultCounts->merge($dbCounts);

        // 5. Urutkan berdasarkan jumlah (terbanyak ke terkecil)
        $bidangUsahaCounts = $bidangUsahaCounts->sortDesc();

        // [DIHAPUS] Perhitungan $count... yang lama
        // $countMall = $projects->where('bidang_usaha', 'Mall')->whereIn('status', ['On-going', 'New Project'])->count();
        // ... (sisa perhitungan lama dihapus) ...
        // $countOthers = $projects->whereNotIn('bidang_usaha', ['Mall', 'Office', 'Pelabuhan', 'Retail', 'Bandara'])
        //     ->whereIn('status', ['On-going', 'New Project'])->count();

        $finishedProject = $projects->where('status', 'Finished')->count();
        $ongoingProject = $projects->where('status', 'On-going')->count();
        $newProject = $projects->where('status', 'New Project')->count();
        $totalProject = $projects->count();

        $totalUnfinishedTasks = 0;
        $currentTime = Carbon::now()->format('H:i:s');
        $currentDate = Carbon::now()->format('d M Y');

        // [DIUBAH] Loop ini sekarang memproses SEMUA proyek ($projects), bukan hanya $ongoingProjects
        foreach ($projects as $p) {
            $TasksProject = $tasks->where('project_code', $p->project_code);
            $p->countTasksProject = $TasksProject->count();
            // [DIUBAH] Menambahkan 'Terpasang' ke status selesai
            $p->countFinishedTasksProject = $TasksProject->whereIn('status', ['Aktif', 'Terpasang', 'Tidak Pakai'])->count();
            $p->totalprogress = $p->countTasksProject > 0 ? ($p->countFinishedTasksProject / $p->countTasksProject) * 100 : 0;

            $p->countitemEntries = $itemEntries->where('project_code', $p->project_code)->count();
            $p->countitemExits = $itemExits->where('project_code', $p->project_code)->count();
            $p->countitemAdmins = $itemAdmins->where('project_code', $p->project_code)->count();

            $p->totalItemCount = $p->countitemEntries + $p->countitemExits + $p->countitemAdmins;

            $p->countitemEntriesSesuai = $itemEntries->where('project_code', $p->project_code)->where('status', 'Sesuai')->count();
            $p->countitemExitsSesuai = $itemExits->where('project_code', $p->project_code)->where('status', 'Sesuai')->count();
            $p->countitemAdminsSesuai = $itemAdmins->where('project_code', $p->project_code)->where('status', 'Sesuai')->count();

            $p->totalItemCountSesuai = $p->countitemEntriesSesuai + $p->countitemExitsSesuai + $p->countitemAdminsSesuai;

            $p->totalprogresItem = $p->totalItemCount > 0 ? ($p->totalItemCountSesuai / $p->totalItemCount) * 100 : 0;
            $infra_tasks = $TasksProject->where('tipe_gate', 'INFRA');
            $penarikanTasks = [
                'UTP',
                'FO',
                'Power',
                'Pasang Panel',
                'Splising',
                'Instalasi (UTP)',
                'Instalasi (FO)',
                'Instalasi (Power)'
            ];
            $pulauTasks = [
                'Pondasi',
                'Plester',
                'Looping',
                'ACI',
                'Dispenser',
                'Boomgate',
                'Tiang Kamera',
                'TV / Rambu Tarif',
                'Connect',
                'Cat Pulau'
            ];
            $allInfraTasks = array_merge($penarikanTasks, $pulauTasks);
            $infraDoneStatus = ['Aktif']; // Status "Selesai" untuk Infra

            $p->totalInfraTasksCount = 0;
            $p->doneInfraTasksCount = 0;

            $infraTaskGroups = $infra_tasks->groupBy('nama_gate');

            foreach ($infraTaskGroups as $nama_gate => $plotingTasks) {
                // Lewati placeholder kantong jika ada
                if ($nama_gate === 'K_PLACEHOLDER') continue;

                $tasksMap = $plotingTasks->keyBy('task');
                foreach ($allInfraTasks as $taskName) {
                    $p->totalInfraTasksCount++;
                    $currentTask = $tasksMap->get($taskName);
                    if ($currentTask && in_array($currentTask->status, $infraDoneStatus)) {
                        $p->doneInfraTasksCount++;
                    }
                }
            }
        }

        return view('home', compact(
            'projects',
            'kantongs',
            'accessData',
            'tasks',
            'finishedProject',
            'ongoingProject',
            'newProject',
            'currentDate',
            'currentTime',
            'bidangUsahaCounts', // [MODIFIKASI] Mengganti $count... dengan $bidangUsahaCounts
            'totalProject',
            // [DIUBAH] Variabel $ongoingProjects tidak lagi dikirim karena kita menggunakan $projects
            // 'ongoingProjects', 
            'itemEntries',
            'itemExits',
            'itemAdmins'
        ));
    }

    public function checkAndUpdateStatus()
    {
        $projects = Project::all();
        $tasks = TaskV2::whereIn('project_code', $projects->pluck('project_code'))->get();

        $data = [];

        foreach ($projects as $p) {
            $TasksProject = $tasks->where('project_code', $p->project_code);
            $countTasksProject = $TasksProject->count();
            // [DIUBAH] Menambahkan 'Terpasang' ke status selesai
            $countFinishedTasksProject = $TasksProject->whereIn('status', ['Aktif', 'Terpasang', 'Tidak Pakai'])->count();
            $totalprogress = $countTasksProject > 0 ? ($countFinishedTasksProject / $countTasksProject) * 100 : 0;

            $newDate = $p->created_at->addDays(7);
            $today = now();

            if ($countTasksProject > 0 && $totalprogress == 100) {
                $p->status = 'Finished';
            } else {
                if ($today <= $newDate) {
                    $p->status = 'New Project';
                } else {
                    $p->status = 'On-going';
                }
            }

            $p->save();

            $data[] = [
                'project_code' => $p->project_code,
                'countTasksProject' => $countTasksProject,
                'countFinishedTasksProject' => $countFinishedTasksProject,
                'totalprogress' => $totalprogress,
                'status_before' => $p->getOriginal('status'),
                'status_after' => $p->status,
                'Date baru' => $newDate,
            ];
        }

        return response()->json(['message' => 'Statuses updated successfully.', 'data' => $data]);
    }

    public function destroy($project_code)
    {
        if (!auth()->check() || !in_array(auth()->user()->role, ['Admin', 'Manajer'])) {
            return redirect()->route('projects')->with('error', 'You are not authorized to delete this project.');
        }

        $project = Project::where('project_code', $project_code)->first();

        if (!$project) {
            return redirect()->route('projects')->with('error', 'Project not found.');
        }

        $project->delete();

        return redirect()->route('projects')->with('success', 'Project has been deleted successfully.');
    }
}
