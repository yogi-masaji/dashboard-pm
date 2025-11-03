<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use Illuminate\Support\Facades\Redirect;
use App\Models\Kantong; // Pastikan model Kantong di-import
use App\Models\AccessKantong; // Pastikan model AccessKantong di-import
use App\Models\TaskV2; // Mengganti Task dengan TaskV2
use App\Models\ItemEntry;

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
        return view('addproject', compact('users'));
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

        $total_pm = array_sum($request->input('pm_quantity', []));
        $total_pk = array_sum($request->input('pk_quantity', []));

        return redirect()->route('additem', [
            'project_code' => $project_code,
            'total_pm' => $total_pm,
            'total_pk' => $total_pk
        ]);
    }


    public function displayProjects(Request $request)
    {
        $projects = Project::all();
        return view('projects', compact('projects'));
    }

    public function edit($project_code)
    {
        $project = Project::where('project_code', $project_code)->firstOrFail();
        $users = User::all(); // DITAMBAHKAN: Mengambil semua user
        return view('editproject', compact('project', 'users')); // DITAMBAHKAN: Mengirim data users ke view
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

        $countMall = $projects->where('bidang_usaha', 'Mall')->whereIn('status', ['On-going', 'New Project'])->count();
        $countOffice = $projects->where('bidang_usaha', 'Office')->whereIn('status', ['On-going', 'New Project'])->count();
        $countPelabuhan = $projects->where('bidang_usaha', 'Pelabuhan')->whereIn('status', ['On-going', 'New Project'])->count();
        $countRetail = $projects->where('bidang_usaha', 'Retail')->whereIn('status', ['On-going', 'New Project'])->count();
        $countBandara = $projects->where('bidang_usaha', 'Bandara')->whereIn('status', ['On-going', 'New Project'])->count();
        $countOthers = $projects->whereNotIn('bidang_usaha', ['Mall', 'Office', 'Pelabuhan', 'Retail', 'Bandara'])
            ->whereIn('status', ['On-going', 'New Project'])->count();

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
            'countMall',
            'countOffice',
            'countPelabuhan',
            'countRetail',
            'countBandara',
            'countOthers',
            'totalProject',
            // [DIUBAH] Variabel $ongoingProjects tidak lagi dikirim karena kita menggunakan $projects
            // 'ongoingProjects', 
            'itemEntries',
            'itemExits',
            'itemAdmins',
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
