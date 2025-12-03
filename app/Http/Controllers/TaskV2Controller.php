<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\TaskV2;
use App\Models\TaskHistory;
use App\Models\Board;
use App\Models\Division;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class TaskV2Controller extends Controller
{
    /**
     * Menampilkan langkah 1: form untuk mendefinisikan kantong parkir.
     *
     * @param string $project_code
     * @return \Illuminate\View\View
     */
    public function createStep1($project_code)
    {
        $project = Project::where('project_code', $project_code)->firstOrFail();
        // Menggunakan view 'add_kantong_pm_pk' yang sudah Anda buat
        $type = 'both'; // Menandakan ini adalah alur gabungan yang lama
        return view('add_kantong_pm_pk', compact('project_code', 'project', 'type'));
    }

    /**
     * BARU: Menampilkan langkah 1 untuk tipe spesifik (PM atau PK).
     *
     * @param string $project_code
     * @param string $type
     * @return \Illuminate\View\View
     */
    public function createStep1ByType($project_code, $type)
    {
        if (!in_array($type, ['pm', 'pk'])) {
            abort(404);
        }
        $project = Project::where('project_code', $project_code)->firstOrFail();

        // [DIUBAH] Cek apakah sudah ada task untuk tipe ini untuk menentukan mode form
        $existingTask = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', strtoupper($type))
            ->first();

        $isAddingKantong = !is_null($existingTask);
        $existingStartDate = $existingTask->start_date ?? null;
        $existingEndDate = $existingTask->end_date ?? null;

        return view('add_kantong_pm_pk', compact(
            'project_code',
            'project',
            'type',
            'isAddingKantong',   // Flag untuk view: true jika hanya menambah kantong
            'existingStartDate', // Kirim tanggal yang ada ke view
            'existingEndDate'    // Kirim tanggal yang ada ke view
        ));
    }


    /**
     * Menyimpan data kantong dari langkah 1 ke session dan lanjut ke langkah 2.
     *
     * @param \Illuminate\Http\Request $request
     * @param string $project_code
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeStep1(Request $request, $project_code)
    {
        $request->validate([
            'kantong_pm.*' => 'nullable|string|max:255',
            'kantong_pk.*' => 'nullable|string|max:255',
            // BARU: Validasi untuk timeline
            'start_date_pm' => 'nullable|date',
            'end_date_pm' => 'nullable|date|after_or_equal:start_date_pm',
            'start_date_pk' => 'nullable|date',
            'end_date_pk' => 'nullable|date|after_or_equal:start_date_pk',
        ]);

        // Filter input yang kosong
        $kantong_pm = array_filter($request->input('kantong_pm', []));
        $kantong_pk = array_filter($request->input('kantong_pk', []));

        if (empty($kantong_pm) && empty($kantong_pk)) {
            return redirect()->back()->withErrors(['msg' => 'Harap isi setidaknya satu kantong PM atau PK.'])->withInput();
        }

        $kantongData = [
            'pm' => $kantong_pm,
            'pk' => $kantong_pk,
            // BARU: Simpan timeline ke array
            'start_date_pm' => $request->input('start_date_pm'),
            'end_date_pm' => $request->input('end_date_pm'),
            'start_date_pk' => $request->input('start_date_pk'),
            'end_date_pk' => $request->input('end_date_pk'),
        ];

        // Simpan ke session untuk digunakan di langkah berikutnya
        Session::put('kantong_data_' . $project_code, $kantongData);

        return redirect()->route('tasks.v2.create.step2', ['project_code' => $project_code]);
    }

    /**
     * BARU: Menyimpan data kantong dari langkah 1 (per tipe) ke session.
     *
     * @param \Illuminate\Http\Request $request
     * @param string $project_code
     * @param string $type
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeStep1ByType(Request $request, $project_code, $type)
    {
        if (!in_array($type, ['pm', 'pk'])) {
            abort(404);
        }

        $kantong_pm = [];
        $kantong_pk = [];
        $kantongData = [];

        if ($type == 'pm') {
            $request->validate([
                'kantong_pm.*' => 'nullable|string|max:255',
                'start_date_pm' => 'required|date',
                'end_date_pm' => 'required|date|after_or_equal:start_date_pm',
            ]);
            $kantong_pm = array_filter($request->input('kantong_pm', []));
            $kantongData = [
                'pm' => $kantong_pm,
                'pk' => [],
                'start_date_pm' => $request->input('start_date_pm'),
                'end_date_pm' => $request->input('end_date_pm'),
            ];
        } else { // type == 'pk'
            $request->validate([
                'kantong_pk.*' => 'nullable|string|max:255',
                'start_date_pk' => 'required|date',
                'end_date_pk' => 'required|date|after_or_equal:start_date_pk',
            ]);
            $kantong_pk = array_filter($request->input('kantong_pk', []));
            $kantongData = [
                'pm' => [],
                'pk' => $kantong_pk,
                'start_date_pk' => $request->input('start_date_pk'),
                'end_date_pk' => $request->input('end_date_pk'),
            ];
        }

        if (empty($kantong_pm) && empty($kantong_pk)) {
            return redirect()->back()->withErrors(['msg' => 'Harap isi setidaknya satu kantong.'])->withInput();
        }


        // Simpan ke session untuk digunakan di langkah berikutnya
        Session::put('kantong_data_' . $project_code, $kantongData);

        return redirect()->route('tasks.v2.create.step2', ['project_code' => $project_code]);
    }


    /**
     * Menampilkan langkah 2: form untuk mendefinisikan access per kantong.
     *
     * @param string $project_code
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function createStep2($project_code)
    {
        $project = Project::where('project_code', $project_code)->firstOrFail();
        $kantongData = Session::get('kantong_data_' . $project_code);

        if (!$kantongData) {
            // Jika data session hilang, kembalikan ke langkah 1
            return redirect()->route('projects')
                ->withErrors(['msg' => 'Sesi data kantong tidak ditemukan, silakan mulai lagi.']);
        }

        // Menggunakan view 'add_access_by_kantong' yang sudah Anda buat
        return view('add_access_by_kantong', compact('project', 'kantongData'));
    }

    /**
     * Menyimpan data access dan membuat semua record tugas di tabel tasks_v2.
     *
     * @param \Illuminate\Http\Request $request
     * @param string $project_code
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeTasks(Request $request, $project_code)
    {
        $project = Project::where('project_code', $project_code)->firstOrFail();
        $accessData = $request->input('access', []);
        $kantongData = Session::get('kantong_data_' . $project_code);

        $startDatePm = $kantongData['start_date_pm'] ?? null;
        $endDatePm = $kantongData['end_date_pm'] ?? null;
        $startDatePk = $kantongData['start_date_pk'] ?? null;
        $endDatePk = $kantongData['end_date_pk'] ?? null;

        $tasksList = ['DESPENSER', 'CPU', 'INTERCOM', 'PA2KIT', 'PRINTER', 'READER RFID', 'BARCODE', 'SPEAKER & AMPLY', 'UPS', 'MONITOR', 'TIANG CAMERA NOPOL', 'HOUSING', 'CAM NOPOL', 'CAM WAJAH', 'STATUS LPR', 'STATUS WUZZ', 'STATUS VO', 'STATUS INET', 'DISPLAY TARIF', 'BOOMGATE', 'STATUS GATE'];
        $tasksToInsert = [];
        $now = now();
        $createdTypes = [];

        if (isset($accessData['pm'])) {
            $createdTypes['PM'] = true;
            foreach ($accessData['pm'] as $nama_kantong => $jenisKendaraan) {
                if (isset($jenisKendaraan['jenis'])) {
                    foreach ($jenisKendaraan['jenis'] as $index => $jenis) {
                        $jumlah = $jenisKendaraan['jumlah'][$index] ?? 1;
                        for ($i = 1; $i <= $jumlah; $i++) {
                            $nama_gate = "PM {$jenis} {$i}";
                            foreach ($tasksList as $taskName) {
                                $tasksToInsert[] = ['project_code' => $project_code, 'nama_kantong' => $nama_kantong, 'tipe_gate' => 'PM', 'nama_gate' => $nama_gate, 'task' => $taskName, 'status' => 'Belum Dikerjakan', 'start_date' => $startDatePm, 'end_date' => $endDatePm, 'created_at' => $now, 'updated_at' => $now];
                            }
                        }
                    }
                }
            }
        }

        if (isset($accessData['pk'])) {
            $createdTypes['PK'] = true;
            foreach ($accessData['pk'] as $nama_kantong => $jenisKendaraan) {
                if (isset($jenisKendaraan['jenis'])) {
                    foreach ($jenisKendaraan['jenis'] as $index => $jenis) {
                        $jumlah = $jenisKendaraan['jumlah'][$index] ?? 1;
                        for ($i = 1; $i <= $jumlah; $i++) {
                            $nama_gate = "PK {$jenis} {$i}";
                            foreach ($tasksList as $taskName) {
                                $tasksToInsert[] = ['project_code' => $project_code, 'nama_kantong' => $nama_kantong, 'tipe_gate' => 'PK', 'nama_gate' => $nama_gate, 'task' => $taskName, 'status' => 'Belum Dikerjakan', 'start_date' => $startDatePk, 'end_date' => $endDatePk, 'created_at' => $now, 'updated_at' => $now];
                            }
                        }
                    }
                }
            }
        }

        if (!empty($tasksToInsert)) {
            TaskV2::insert($tasksToInsert);
        }

        // [LOGIC BARU] Otomatis buat card di Kanban Board
        if (isset($createdTypes['PM'])) {
            $this->createOrUpdateAssemblyCard($project_code, 'Perakitan Asset PM', $startDatePm, $endDatePm, 'PM', false, 'IT', 'PM');
        }
        if (isset($createdTypes['PK'])) {
            $this->createOrUpdateAssemblyCard($project_code, 'Perakitan Asset PK', $startDatePk, $endDatePk, 'PK', false, 'IT', 'PK');
        }

        Session::forget('kantong_data_' . $project_code);

        $project_name = $project->project_name;
        return redirect()->route('location.page', ['project_name' => $project_name])->with('success', 'Semua tugas berhasil dibuat.');
    }

    /**
     * BARU: Menambah access baru dari modal di location page.
     *
     * @param \Illuminate\Http\Request $request
     * @param string $project_code
     * @return \Illuminate\Http\RedirectResponse
     */
    public function addAccess(Request $request, $project_code)
    {
        $validator = Validator::make($request->all(), [
            'nama_kantong' => 'required|string|max:255',
            'tipe_gate' => 'required|string|in:PM,PK',
            'jenis' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $nama_kantong = $request->input('nama_kantong');
        $tipe_gate = $request->input('tipe_gate');
        $jenis = $request->input('jenis');
        $jumlah = $request->input('jumlah');

        $existingTask = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', $tipe_gate)
            ->select('start_date', 'end_date')
            ->first();

        $start_date = $existingTask->start_date ?? null;
        $end_date = $existingTask->end_date ?? null;

        $existingGates = TaskV2::where('project_code', $project_code)->where('nama_kantong', $nama_kantong)->where('tipe_gate', $tipe_gate)->where('nama_gate', 'LIKE', "{$tipe_gate} {$jenis} %")->pluck('nama_gate');
        $lastNumber = 0;
        foreach ($existingGates as $gateName) {
            if (preg_match('/(\d+)$/', $gateName, $matches)) {
                $number = (int) $matches[1];
                if ($number > $lastNumber) {
                    $lastNumber = $number;
                }
            }
        }

        $tasksList = ['DESPENSER', 'CPU', 'INTERCOM', 'PA2KIT', 'PRINTER', 'READER RFID', 'BARCODE', 'SPEAKER & AMPLY', 'UPS', 'MONITOR', 'TIANG CAMERA NOPOL', 'HOUSING', 'CAM NOPOL', 'CAM WAJAH', 'STATUS LPR', 'STATUS WUZZ', 'STATUS VO', 'STATUS INET', 'DISPLAY TARIF', 'BOOMGATE', 'STATUS GATE'];
        $tasksToInsert = [];
        $now = now();
        $startNumber = $lastNumber + 1;
        $endNumber = $lastNumber + $jumlah;

        for ($i = $startNumber; $i <= $endNumber; $i++) {
            $nama_gate = "{$tipe_gate} {$jenis} {$i}";
            foreach ($tasksList as $taskName) {
                $tasksToInsert[] = ['project_code' => $project_code, 'nama_kantong' => $nama_kantong, 'tipe_gate'    => $tipe_gate, 'nama_gate'    => $nama_gate, 'task'         => $taskName, 'status'       => 'Belum Dikerjakan', 'start_date'   => $start_date, 'end_date'     => $end_date, 'created_at'   => $now, 'updated_at'   => $now];
            }
        }

        if (!empty($tasksToInsert)) {
            TaskV2::insert($tasksToInsert);
        }

        return redirect()->back()->with('success', "{$jumlah} access baru untuk {$nama_kantong} berhasil ditambahkan.");
    }


    /**
     * Menyimpan data Office & IP, lalu membuat task-task terkait.
     *
     * @param \Illuminate\Http\Request $request
     * @param string $project_code
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeOfficeTask(Request $request, $project_code)
    {
        $request->validate(['nama' => 'required|string|max:255', 'ip'   => 'required|string|max:255']);
        $startDate = null;
        $endDate = null;

        $isFirstOfficeTask = TaskV2::where('project_code', $project_code)->where('tipe_gate', 'OFFICE')->doesntExist();

        if ($isFirstOfficeTask) {
            $request->validate(['start_date' => 'required|date', 'end_date'   => 'required|date|after_or_equal:start_date']);
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');
        } else {
            $existingOfficeTask = TaskV2::where('project_code', $project_code)->where('tipe_gate', 'OFFICE')->first();
            $startDate = $existingOfficeTask->start_date;
            $endDate = $existingOfficeTask->end_date;
        }

        TaskV2::create(['project_code' => $project_code, 'tipe_gate'    => 'OFFICE', 'nama'         => $request->input('nama'), 'ip'           => $request->input('ip'), 'task'         => null, 'status'       => 'Belum Dikerjakan', 'executor'     => Auth::user()->name, 'start_date'   => $startDate, 'end_date'     => $endDate]);

        // [LOGIC BARU] Buat card hanya jika ini task office pertama
        if ($isFirstOfficeTask) {
            $this->createOrUpdateAssemblyCard($project_code, 'Perakitan Asset Office', $startDate, $endDate, 'OFFICE', false, 'IT', 'OFFICE');
        }

        return redirect()->back()->with('success', 'Asset Office ' . $request->input('nama') . ' berhasil ditambahkan.');
    }

    // ===============================================================================
    // [LOGIKA DIUBAH] LOGIKA UNTUK INFRA
    // ===============================================================================

    /**
     * [DIUBAH] Menyimpan Kantong Infra baru.
     * Membuat satu placeholder task agar kantong bisa dipilih di dropdown.
     * Menyimpan tipe kantong (PM/PK/OFFICE) ke kolom 'nama'.
     *
     * @param \Illuminate\Http\Request $request
     * @param string $project_code
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeKantongInfra(Request $request, $project_code)
    {
        // [PERUBAHAN] Tambah validasi untuk tipe_kantong_infra
        $request->validate([
            'nama_kantong' => 'required|string|max:255|unique:tasks_v2,nama_kantong,NULL,id_task,project_code,' . $project_code . ',tipe_gate,INFRA',
            'tipe_kantong_infra' => 'required|string|in:PM,PK,OFFICE' // Validasi input baru
        ]);

        // [PERUBAHAN] Ambil tipe kantong dari request
        $tipe_kantong = $request->input('tipe_kantong_infra'); // PM, PK, or OFFICE

        $startDate = null;
        $endDate = null;

        // [PERUBAHAN] Cek apakah ini task infra pertama untuk TIPE INI (PM/PK/OFFICE)
        $isFirstOfThisInfraType = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->where('nama', $tipe_kantong) // Cek sub-tipe di kolom 'nama'
            ->doesntExist();

        // Tentukan timeline
        $existingInfraTask = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->first();

        if ($existingInfraTask) {
            // Jika sudah ada task infra lain, pakai timeline yg ada
            $startDate = $existingInfraTask->start_date;
            $endDate = $existingInfraTask->end_date;
        } else {
            // Jika ini task infra pertama di proyek ini, validasi tanggal
            $request->validate([
                'start_date' => 'required|date',
                'end_date'   => 'required|date|after_or_equal:start_date'
            ]);
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');
        }


        // Buat satu task placeholder agar kantong ini "ada" di database
        TaskV2::create([
            'project_code' => $project_code,
            'nama_kantong' => $request->input('nama_kantong'),
            'tipe_gate'    => 'INFRA',
            'nama_gate'    => 'K_PLACEHOLDER', // Nama khusus untuk placeholder
            'task'         => 'K_PLACEHOLDER', // Task khusus untuk placeholder
            'nama'         => $tipe_kantong, // [PERUBAHAN] Simpan tipe (PM/PK/OFFICE) di kolom 'nama'
            'status'       => 'Tidak Pakai', // Tidak akan dihitung dalam progress
            'executor'     => Auth::user()->name,
            'start_date'   => $startDate,
            'end_date'     => $endDate,
        ]);

        // [LOGIC BARU] Buat card Kanban jika ini adalah tipe infra pertama (PM/PK/OFFICE)
        if ($isFirstOfThisInfraType) {
            $this->createOrUpdateAssemblyCard(
                $project_code,
                'Pengerjaan Infra ' . $tipe_kantong, // Judul Kartu: "Pengerjaan Infra PM", "Pengerjaan Infra PK", etc.
                $startDate,
                $endDate,
                'INFRA',      // Tipe gate utama
                false,        // isUpdateOnly = false
                'Infrastructure',      // Nama Divisi
                $tipe_kantong // Sub-tipe: PM, PK, or OFFICE
            );
        }

        return redirect()->back()->with('success', 'Kantong Infra ' . $request->input('nama_kantong') . ' (' . $tipe_kantong . ') berhasil ditambahkan.');
    }

    /**
     * [DIUBAH] Menyimpan data Ploting Infra, lalu membuat task-task terkait.
     * Task baru akan mewarisi tipe kantong (PM/PK/OFFICE) dari placeholder.
     *
     * @param \Illuminate\Http\Request $request
     * @param string $project_code
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeInfraTask(Request $request, $project_code)
    {
        $request->validate([
            'nama_kantong' => 'required|string|max:255|exists:tasks_v2,nama_kantong,project_code,' . $project_code . ',tipe_gate,INFRA',
            'nama_ploting' => 'required|string|max:255'
        ]);

        $nama_kantong = $request->input('nama_kantong');

        // Ambil timeline dan TIPE KANTONG dari task placeholder yang sudah ada
        $existingInfraTask = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->where('nama_kantong', $nama_kantong)
            // ->where('task', 'K_PLACEHOLDER') // Lebih spesifik jika perlu
            ->first();

        if (!$existingInfraTask) {
            return redirect()->back()->withErrors(['msg' => 'Kantong tidak ditemukan. Harap buat kantong terlebih dahulu.']);
        }

        $startDate = $existingInfraTask->start_date;
        $endDate = $existingInfraTask->end_date;
        $tipe_kantong = $existingInfraTask->nama; // [PERUBAHAN] Ambil tipe (PM/PK/OFFICE) dari kolom 'nama'

        $nama_ploting = $request->input('nama_ploting'); // Disimpan di 'nama_gate'

        // ... (daftar $penarikanTasks dan $pulauTasks) ...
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
            'Pedestal',
            'Box Rambu Tarif',
            'TV Rambu Tarif',
            'Connect',
            'Cat Pulau',
            'Lampu Sorot',
            'Camera Nopol',
            'Rambu Sosialisasi',
            'LED Palang',
        ];
        $allInfraTasks = array_merge($penarikanTasks, $pulauTasks);

        $tasksToInsert = [];
        $now = now();

        foreach ($allInfraTasks as $taskName) {
            $tasksToInsert[] = [
                'project_code' => $project_code,
                'nama_kantong' => $nama_kantong,
                'tipe_gate'    => 'INFRA',
                'nama_gate'    => $nama_ploting, // 'nama_gate' digunakan untuk 'nama_ploting'
                'nama'         => $tipe_kantong, // [PERUBAHAN] Wariskan tipe (PM/PK/OFFICE) ke semua task
                'ip'           => null,
                'task'         => $taskName,
                'status'       => 'Belum Dikerjakan',
                'executor'     => Auth::user()->name,
                'start_date'   => $startDate,
                'end_date'     => $endDate,
                'created_at'   => $now,
                'updated_at'   => $now
            ];
        }

        if (!empty($tasksToInsert)) {
            TaskV2::insert($tasksToInsert);
        }

        // Tidak perlu create card di sini, sudah di handle di storeKantongInfra

        return redirect()->back()->with('success', 'Ploting Infra ' . $nama_ploting . ' berhasil ditambahkan.');
    }


    public function updateInfraInfo(Request $request, $project_code)
    {
        $request->validate([
            'old_nama_ploting' => 'required|string|max:255',
            'nama_ploting'     => 'required|string|max:255',
            'nama_kantong'     => 'required|string|max:255'
        ]);

        $tasks = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->where('nama_kantong', $request->input('nama_kantong'))
            ->where('nama_gate', $request->input('old_nama_ploting')) // 'nama_gate' stores 'nama_ploting'
            ->get();

        if ($tasks->isEmpty()) {
            return redirect()->back()->withErrors(['msg' => 'Ploting Infra tidak ditemukan.']);
        }

        foreach ($tasks as $task) {
            $task->nama_gate = $request->input('nama_ploting'); // Update 'nama_gate'
            $task->save();
        }

        return redirect()->back()->with('success', 'Informasi Ploting Infra berhasil diperbarui.');
    }

    /**
     * Menghapus Ploting Infra beserta semua task-nya.
     *
     * @param \Illuminate\Http\Request $request
     * @param string $project_code
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroyPloting(Request $request, $project_code)
    {
        $request->validate(['nama_ploting' => 'required|string|max:255']);
        $nama_ploting = $request->input('nama_ploting');

        TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->where('nama_gate', $nama_ploting) // 'nama_gate' stores 'nama_ploting'
            ->where('task', '!=', 'K_PLACEHOLDER') // Jangan hapus placeholder
            ->delete();

        return redirect()->back()->with('success', 'Ploting ' . $nama_ploting . ' beserta semua tugasnya berhasil dihapus.');
    }

    // ===============================================================================
    // AKHIR LOGIKA INFRA
    // ===============================================================================


    /**
     * Memperbarui status dan data lain dari sebuah task.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        // [DIUBAH] Status validasi diperluas untuk mencakup status INFRA
        $request->validate([
            'id_task' => 'required|integer|exists:tasks_v2,id_task',
            'status' => 'required|string|in:Belum Dikerjakan,Terpasang,Aktif,Belum Aktif,Tidak Pakai,Terseting Belum Terpasang,Belum Ada Asset,Existing,Belum Terpasang',
            'executor' => 'required|string|max:255',
            'bukti_pekerjaan' => 'nullable|file|image|max:15120',
            'notes' => 'nullable|string',
            'outstanding' => 'nullable|string'
        ]);

        $task = TaskV2::find($request->input('id_task'));
        if (!$task) {
            return redirect()->back()->withErrors(['msg' => 'Tugas tidak ditemukan.']);
        }

        // Jangan proses update untuk task placeholder
        if ($task->task === 'K_PLACEHOLDER') {
            return redirect()->back()->with('success', 'Tugas placeholder tidak perlu diperbarui.');
        }

        TaskHistory::create([
            'task_v2_id'  => $task->id_task,
            'executor'    => $request->input('executor'),
            'status'      => $request->input('status'),
            'notes'       => $request->input('notes'),
            'outstanding' => $request->input('outstanding')
        ]);

        $task->status = $request->input('status');
        $task->notes = $request->input('notes');
        $task->outstanding = $request->input('outstanding');
        $task->executor = $request->input('executor');

        if ($request->hasFile('bukti_pekerjaan')) {
            if ($task->bukti_pekerjaan) {
                Storage::disk('public')->delete('bukti_pekerjaan/' . $task->bukti_pekerjaan);
            }
            $filePath = $request->file('bukti_pekerjaan')->store('bukti_pekerjaan', 'public');
            $task->bukti_pekerjaan = basename($filePath);
        }

        $task->save();

        // [LOGIC BARU] Update progress card di Kanban setelah status task berubah
        $subType = null;
        $divisionName = null;

        if (in_array($task->tipe_gate, ['PM', 'PK', 'OFFICE'])) {
            $subType = $task->tipe_gate; // PM, PK, or OFFICE
            $divisionName = 'IT';
        } elseif ($task->tipe_gate === 'INFRA') {
            $subType = $task->nama; // 'PM', 'PK', 'OFFICE', 'PANEL', 'BACKBONE', etc.
            $divisionName = 'Infrastructure';
        }

        // Pastikan subType (dari task->nama) tidak null atau kosong
        if ($divisionName && $subType) {
            $this->updateAssemblyCardProgress($task->project_code, $task->tipe_gate, $divisionName, $subType);
        }

        return redirect()->back()->with('success', 'Tugas ' . $task->task . ' berhasil diperbarui.');
    }

    // START: METHOD BARU UNTUK UPDATE INFO OFFICE
    public function updateOfficeInfo(Request $request, $project_code)
    {
        $request->validate([
            'old_nama' => 'required|string|max:255',
            'nama'     => 'required|string|max:255',
            'ip'       => 'required|string|max:255'
        ]);
        $tasks = TaskV2::where('project_code', $project_code)
            ->where('nama', $request->input('old_nama'))
            ->where('tipe_gate', 'OFFICE')
            ->get();
        if ($tasks->isEmpty()) {
            return redirect()->back()->withErrors(['msg' => 'Office asset tidak ditemukan.']);
        }
        foreach ($tasks as $task) {
            $task->nama = $request->input('nama');
            $task->ip = $request->input('ip');
            $task->save();
        }
        return redirect()->back()->with('success', 'Informasi Office Asset berhasil diperbarui.');
    }

    // START: METHOD BARU UNTUK UPDATE INFO GATE (PM/PK)
    public function updateGateInfo(Request $request, $project_code)
    {
        $request->validate([
            'old_nama_gate' => 'required|string|max:255',
            'nama_gate'     => 'required|string|max:255',
            'ip_address'    => 'nullable|string|max:255',
            'nama_kantong'  => 'required|string|max:255'
        ]);
        $tasks = TaskV2::where('project_code', $project_code)
            ->where('nama_gate', $request->input('old_nama_gate'))
            ->where('nama_kantong', $request->input('nama_kantong'))
            ->whereIn('tipe_gate', ['PM', 'PK'])
            ->get();

        if ($tasks->isEmpty()) {
            return redirect()->back()->withErrors(['msg' => 'Gate tidak ditemukan pada kantong yang spesifik.']);
        }
        $new_ip = $request->input('ip_address');
        foreach ($tasks as $task) {
            $task->nama_gate = $request->input('nama_gate');
            $task->ip = $new_ip;
            $task->save();
        }
        return redirect()->back()->with('success', 'Informasi Gate berhasil diperbarui.');
    }

    public function getHistory($id)
    {
        $task = TaskV2::with('histories')->find($id);
        if (!$task) {
            return response()->json(['error' => 'Task tidak ditemukan'], 404);
        }
        $formattedHistories = $task->histories->map(function ($history) {
            return [
                'tanggal' => $history->created_at->format('d/m/Y H:i'),
                'executor' => $history->executor,
                'status' => $history->status,
                'notes' => $history->notes ?? '-',
                'outstanding' => $history->outstanding ?? '-'
            ];
        });
        return response()->json($formattedHistories);
    }

    public function getProjectHistory($project_code)
    {
        $histories = TaskHistory::with('taskV2')
            ->whereHas('taskV2', function ($query) use ($project_code) {
                $query->where('project_code', $project_code)
                    ->where('task', '!=', 'K_PLACEHOLDER'); // Jangan tampilkan history placeholder
            })
            ->orderBy('created_at', 'desc')
            ->get();

        if ($histories->isEmpty()) {
            return response()->json([]);
        }

        $formattedHistories = $histories->map(function ($history) {
            $activity = 'N/A';
            if ($history->taskV2) {
                switch ($history->taskV2->tipe_gate) {
                    case 'PM':
                    case 'PK':
                        $activity = 'Perakitan Asset ' . $history->taskV2->task;
                        break;
                    case 'OFFICE':
                        $activity = 'Perakitan Asset Office ' . $history->taskV2->task . ' (' . $history->taskV2->nama . ')';
                        break;
                    // [BARU] Tambahkan case untuk INFRA
                    case 'INFRA':
                        // [DIUBAH] Tampilkan sub-tipe (PM/PK/PANEL/etc.) dan nama grup (nama_gate)
                        $activity = 'Pengerjaan Infra (' . $history->taskV2->nama . ') ' . $history->taskV2->task . ' [' . $history->taskV2->nama_gate . ']';
                        break;
                    default:
                        $activity = $history->taskV2->task;
                }
            }
            return [
                'tanggal' => $history->created_at->format('d/m/Y H:i'),
                'executor' => $history->executor,
                'action' => $history->status,
                'activity' => $activity,
                'keterangan' => $history->notes ?? '-',
                'outstanding' => $history->outstanding ?? '-'
            ];
        });

        return response()->json($formattedHistories);
    }
    public function destroyOfficeTask(Request $request, $project_code)
    {
        $request->validate(['nama' => 'required|string|max:255']);
        TaskV2::where('project_code', $project_code)
            ->where('nama', $request->input('nama'))
            ->where('tipe_gate', 'OFFICE')
            ->delete();
        return redirect()->back()->with('success', 'Baris Office Asset ' . $request->input('nama') . ' berhasil dihapus.');
    }

    public function destroyGate(Request $request, $project_code)
    {
        $request->validate(['nama_gate' => 'required|string|max:255']);
        $nama_gate = $request->input('nama_gate');
        TaskV2::where('project_code', $project_code)
            ->where('nama_gate', $nama_gate)
            ->delete();
        return redirect()->back()->with('success', 'Gate ' . $nama_gate . ' beserta semua tugasnya berhasil dihapus.');
    }

    public function updateTimeline(Request $request, $project_code, $type)
    {
        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // [LOGIC BARU] Penanganan tipe yang lebih kompleks
        $tipe_gate = $type;
        $subType = null;
        $divisionName = 'IT'; // Default
        $cardTitle = '';

        $query = TaskV2::where('project_code', $project_code);

        if (Str::startsWith($type, 'INFRA-')) {
            $parts = explode('-', $type, 2);
            // [PERUBAHAN DI SINI] Tambahkan tipe baru ke array validasi
            $validInfraSubTypes = ['PM', 'PK', 'OFFICE', 'PANEL', 'BACKBONE', 'ASPAL', 'BONGKAR'];
            if (count($parts) == 2 && in_array($parts[1], $validInfraSubTypes)) {
                $tipe_gate = 'INFRA';
                $subType = $parts[1]; // PM, PK, OFFICE, PANEL, BACKBONE, ASPAL, BONGKAR
                $divisionName = 'Infrastructure';
                $cardTitle = 'Pengerjaan Infra ' . $subType;
                $query->where('tipe_gate', $tipe_gate)->where('nama', $subType); // Filter berdasarkan sub-tipe di kolom 'nama'
            } else {
                return redirect()->back()->withErrors(['msg' => 'Tipe timeline INFRA tidak valid. Gunakan INFRA-PM, INFRA-PK, INFRA-OFFICE, INFRA-PANEL, dll.']);
            }
        } elseif (in_array($type, ['PM', 'PK'])) {
            $tipe_gate = $type;
            $subType = $type;
            $divisionName = 'IT';
            $cardTitle = 'Perakitan Asset ' . $type;
            $query->where('tipe_gate', $tipe_gate);
        } elseif ($type === 'OFFICE') {
            $tipe_gate = 'OFFICE';
            $subType = 'OFFICE';
            $divisionName = 'IT';
            $cardTitle = 'Perakitan Asset Office';
            $query->where('tipe_gate', $tipe_gate);
        } elseif ($type === 'INFRA') {
            // Ini adalah rute lama '/timeline/INFRA'
            // Memperbarui SEMUA task infra, tapi tidak memperbarui kartu kanban spesifik
            $query->where('tipe_gate', 'INFRA');
            // $cardTitle tetap kosong, jadi tidak ada card yg diupdate (aman)
        } else {
            return redirect()->back()->withErrors(['msg' => 'Tipe timeline tidak valid.']);
        }


        $tasksExist = $query->exists();

        if (!$tasksExist) {
            return redirect()->back()->withErrors(['msg' => 'Tidak ada tugas yang ditemukan untuk tipe ' . $type . '.']);
        }

        // Gunakan query yang sudah dibangun untuk update
        $query->update([
            'start_date' => $request->input('start_date'),
            'end_date'   => $request->input('end_date')
        ]);

        // [LOGIC BARU] Update tanggal di card Kanban yang sesuai
        if (!empty($cardTitle)) {
            $this->createOrUpdateAssemblyCard(
                $project_code,
                $cardTitle,
                $request->input('start_date'),
                $request->input('end_date'),
                $tipe_gate,
                true, // isUpdateOnly
                $divisionName,
                $subType
            );
        }


        return redirect()->back()->with('success', 'Timeline untuk ' . $type . ' berhasil diperbarui.');
    }

    // ===============================================================================
    // [LOGIC BARU] METHOD UNTUK MANAJEMEN KARTU KANBAN OTOMATIS
    // ===============================================================================

    /**
     * Membuat atau memperbarui kartu perakitan aset di board Kanban.
     *
     * @param string $project_code
     * @param string $cardTitle
     * @param string|null $startDate
     * @param string|null $endDate
     * @param string $tipe_gate (Tipe utama: PM, PK, OFFICE, INFRA)
     * @param bool $isUpdateOnly
     * @param string $divisionName (Nama Divisi: IT, Infrastructure)
     * @param string|null $subType (Sub-tipe: PM, PK, OFFICE, PANEL, etc.)
     */
    private function createOrUpdateAssemblyCard($project_code, $cardTitle, $startDate, $endDate, $tipe_gate, $isUpdateOnly = false, $divisionName = 'IT', $subType = null)
    {
        try {
            $project = Project::where('project_code', $project_code)->first();
            if (!$project) return;

            $board = Board::where('name', $project->project_name)->first();
            if (!$board) return;

            // [PERUBAHAN] Cari divisi berdasarkan nama dari parameter
            $divisionModel = Division::where('division', $divisionName)->first();
            if (!$divisionModel) return; // Divisi (misal 'Infrastructure' atau 'IT') tidak ditemukan

            $boardData = $board->data;
            $divisionIndex = -1;
            foreach ($boardData['divisions'] as $key => $division) {
                // [PERUBAHAN] Cocokkan dengan ID divisi yang ditemukan
                if ($division['id_division'] == $divisionModel->id_division) {
                    $divisionIndex = $key;
                    break;
                }
            }

            if ($divisionIndex === -1) return; // Divisi tidak ditemukan di board ini

            // Cari kartu yang ada di semua list dalam divisi ini
            $cardIndex = -1;
            $listIndex = -1;
            foreach ($boardData['divisions'][$divisionIndex]['lists'] as $l_idx => $list) {
                foreach ($list['cards'] as $c_idx => $card) {
                    if ($card['title'] === $cardTitle) {
                        $cardIndex = $c_idx;
                        $listIndex = $l_idx;
                        break 2;
                    }
                }
            }

            if ($cardIndex !== -1) { // Kartu sudah ada, update tanggalnya
                $boardData['divisions'][$divisionIndex]['lists'][$listIndex]['cards'][$cardIndex]['start_date'] = $startDate;
                $boardData['divisions'][$divisionIndex]['lists'][$listIndex]['cards'][$cardIndex]['due_date'] = $endDate;
            } elseif (!$isUpdateOnly) { // Kartu belum ada dan ini bukan hanya update, buat baru
                $toDoListIndex = -1;
                foreach ($boardData['divisions'][$divisionIndex]['lists'] as $key => $list) {
                    if (strtolower($list['title']) === 'to do') {
                        $toDoListIndex = $key;
                        break;
                    }
                }
                if ($toDoListIndex === -1) return; // List 'To Do' tidak ditemukan

                $newCard = [
                    'id' => (string) Str::uuid(),
                    'title' => $cardTitle,
                    'description' => 'Monitoring progress ' . $cardTitle . ' untuk proyek ' . $project->project_name,
                    'qty' => null,
                    'unit' => null,
                    'members' => [],
                    'labels' => [],
                    'start_date' => $startDate,
                    'due_date' => $endDate,
                    'progress' => 0,
                    'sub_type' => $subType, // [BARU] Simpan sub-tipe (PM/PK/OFFICE/PANEL...)
                    'is_completed' => false,
                    'comments' => [],
                    'activities' => [['user' => 'System', 'text' => 'created this card automatically.', 'timestamp' => now()->toIso8601String()]],
                ];
                array_push($boardData['divisions'][$divisionIndex]['lists'][$toDoListIndex]['cards'], $newCard);
            }

            $board->data = $boardData;
            $board->save();
        } catch (\Exception $e) {
            Log::error("Failed to create/update assembly card for project {$project_code}: " . $e->getMessage());
        }
    }


    /**
     * Memperbarui progress dan memindahkan kartu di board Kanban.
     *
     * @param string $project_code
     * @param string $tipe_gate (Tipe utama: PM, PK, OFFICE, INFRA)
     * @param string $divisionName (Nama Divisi: IT, Infrastructure)
     * @param string $subType (Sub-tipe: PM, PK, OFFICE, PANEL, etc.)
     */
    private function updateAssemblyCardProgress($project_code, $tipe_gate, $divisionName, $subType)
    {
        if (!$tipe_gate || !$divisionName || !$subType) return;

        try {
            $project = Project::where('project_code', $project_code)->first();
            if (!$project) return;
            $board = Board::where('name', $project->project_name)->first();
            if (!$board) return;

            // [PERUBAHAN] Cari divisi berdasarkan nama dari parameter
            $divisionModel = Division::where('division', $divisionName)->first();
            if (!$divisionModel) return;

            // Hitung progress
            $allTasksQuery = TaskV2::where('project_code', $project_code)
                ->where('tipe_gate', $tipe_gate)
                ->where('task', '!=', 'K_PLACEHOLDER'); // Jangan hitung placeholder

            // [PERUBAHAN] Filter berdasarkan sub-tipe
            if ($tipe_gate === 'INFRA') {
                $allTasksQuery->where('nama', $subType); // Untuk INFRA, sub-tipe ada di 'nama'
            }
            // Untuk IT (PM/PK/OFFICE), $tipe_gate sudah implisit $subType, jadi tidak perlu filter tambahan

            $totalTasks = $allTasksQuery->count();
            // [PERUBAHAN] Menyesuaikan daftar status yang dihitung sebagai 'finished'
            // [PERBAIKAN] 'Belum Terpasang' BUKAN status selesai
            $finishedStatuses = ['Aktif', 'Terpasang', 'Tidak Pakai', 'Terseting Belum Terpasang', 'Existing'];
            $finishedTasks = $allTasksQuery->clone()->whereIn('status', $finishedStatuses)->count();
            $progress = ($totalTasks > 0) ? round(($finishedTasks / $totalTasks) * 100) : 0;

            $boardData = $board->data;
            $divisionIndex = -1;
            foreach ($boardData['divisions'] as $key => $division) {
                // [PERUBAHAN] Cocokkan dengan ID divisi yang ditemukan
                if ($division['id_division'] == $divisionModel->id_division) {
                    $divisionIndex = $key;
                    break;
                }
            }
            if ($divisionIndex === -1) return;

            // [PERUBAHAN] Tentukan judul kartu berdasarkan divisi dan sub-tipe
            $cardTitle = '';
            if ($divisionName === 'IT') {
                $cardTitle = 'Perakitan Asset ' . $subType; // $subType adalah PM, PK, atau OFFICE
            } elseif ($divisionName === 'Infrastructure') {
                $cardTitle = 'Pengerjaan Infra ' . $subType; // $subType adalah PM, PK, OFFICE, PANEL, dll.
            }

            if (empty($cardTitle)) return; // Safety check

            // Temukan kartu, list asal, dan list tujuan
            $cardToMove = null;
            $sourceListIndex = -1;
            $cardIndexInSource = -1;
            $todoListIndex = -1;
            $inProgressListIndex = -1;
            $doneListIndex = -1;

            foreach ($boardData['divisions'][$divisionIndex]['lists'] as $key => $list) {
                if (strtolower($list['title']) === 'to do') $todoListIndex = $key;
                if (strtolower($list['title']) === 'in progress') $inProgressListIndex = $key;
                if (strtolower($list['title']) === 'done') $doneListIndex = $key;

                foreach ($list['cards'] as $c_idx => $card) {
                    // [PERUBAHAN] Cari kartu berdasarkan $cardTitle
                    if ($card['title'] === $cardTitle) {
                        $cardToMove = $card;
                        $sourceListIndex = $key;
                        $cardIndexInSource = $c_idx;
                        break;
                    }
                }
            }

            if (!$cardToMove) return; // Kartu tidak ditemukan

            // Update progress kartu
            $cardToMove['progress'] = $progress;

            // Tentukan list tujuan
            $destinationListIndex = $sourceListIndex;
            if ($progress == 100 && $doneListIndex !== -1) {
                $destinationListIndex = $doneListIndex;
                $cardToMove['is_completed'] = true;
            } elseif ($progress > 0 && $inProgressListIndex !== -1) {
                $destinationListIndex = $inProgressListIndex;
                $cardToMove['is_completed'] = false;
            } elseif ($progress == 0 && $todoListIndex !== -1) {
                $destinationListIndex = $todoListIndex;
                $cardToMove['is_completed'] = false;
            }


            // Pindahkan kartu jika perlu
            if ($sourceListIndex !== $destinationListIndex) {
                // Hapus dari list lama
                array_splice($boardData['divisions'][$divisionIndex]['lists'][$sourceListIndex]['cards'], $cardIndexInSource, 1);
                // Tambahkan ke list baru
                array_push($boardData['divisions'][$divisionIndex]['lists'][$destinationListIndex]['cards'], $cardToMove);
            } else {
                // Hanya update kartu di list yang sama
                $boardData['divisions'][$divisionIndex]['lists'][$sourceListIndex]['cards'][$cardIndexInSource] = $cardToMove;
            }


            $board->data = $boardData;
            $board->save();
        } catch (\Exception $e) {
            Log::error("Failed to update assembly card progress for project {$project_code}: " . $e->getMessage());
        }
    }
    public function destroyTask(Request $request)
    {
        $request->validate(['id_task' => 'required|integer|exists:tasks_v2,id_task']);

        $task = TaskV2::find($request->input('id_task'));

        if (!$task) {
            return redirect()->back()->withErrors(['msg' => 'Task tidak ditemukan.']);
        }

        // Proteksi: Jangan biarkan menghapus header group (task == null)
        // atau placeholder kantong (task == 'K_PLACEHOLDER')
        if (is_null($task->task) || $task->task === 'K_PLACEHOLDER') {
            return redirect()->back()->withErrors(['msg' => 'Task header atau placeholder tidak dapat dihapus.']);
        }

        $taskName = $task->task;
        $task->delete();

        return redirect()->back()->with('success', 'Task "' . $taskName . '" berhasil dihapus.');
    }
    public function storeUtpTask(Request $request, $project_code)
    {
        $request->validate([
            'nama_ploting' => 'required|string',
            'nama_kantong' => 'required|string',
            'utp_name' => 'required|string',
        ]);

        $project = Project::where('project_code', $project_code)->firstOrFail();
        $task_name = 'UTP ' . $request->utp_name;

        // Cek apakah task_name sudah ada untuk plotting ini
        $existingTask = TaskV2::where('project_code', $project_code)
            ->where('nama_gate', $request->nama_ploting)
            ->where('task', $task_name)
            ->exists();

        if ($existingTask) {
            return back()->withErrors(['error' => "Task '{$task_name}' sudah ada di plotting ini."]);
        }

        // Ambil detail (timeline, tipe) dari ploting yang ada
        $existingPlotingTask = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->where('nama_kantong', $request->input('nama_kantong'))
            ->where('nama_gate', $request->input('nama_ploting'))
            ->first();

        if (!$existingPlotingTask) {
            return redirect()->back()->withErrors(['msg' => 'Ploting Infra tidak ditemukan.']);
        }

        // Buat task baru
        TaskV2::create([
            'project_code' => $project_code,
            'nama_gate' => $request->nama_ploting,
            'nama_kantong' => $request->nama_kantong,
            'tipe_gate' => 'INFRA',
            'nama'         => $existingPlotingTask->nama, // Warisi sub-tipe (PM/PK/OFFICE)
            'task' => $task_name,
            'status' => 'Belum Dikerjakan', // Status awal sesuai permintaan
            'executor' => auth()->user()->name ?? 'System', // Atau tambahkan input executor jika perlu
            'start_date'   => $existingPlotingTask->start_date, // Warisi timeline
            'end_date'     => $existingPlotingTask->end_date, // Warisi timeline
        ]);

        return back()->with('success', "Task UTP {$request->utp_name} berhasil ditambahkan ke plotting {$request->nama_ploting}.");
    }


    public function storeCustomInfraTask(Request $request, $project_code)
    {
        // Validasi input dari front-end
        $request->validate([
            'nama_kantong' => 'required|string',
            'nama_ploting' => 'required|string',
            'task_name' => 'required|string|max:255',
        ]);

        $nama_kantong = $request->input('nama_kantong');
        $nama_ploting = $request->input('nama_ploting');
        $task_name = $request->input('task_name');

        // 1. Ambil detail (timeline, tipe) dari ploting yang sudah ada
        // Kita cari task lain di ploting yang sama untuk "mencuri" datanya
        $existingPlotingTask = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->where('nama_kantong', $nama_kantong)
            ->where('nama_gate', $nama_ploting)
            ->first(); // Ambil satu task saja sebagai referensi

        if (!$existingPlotingTask) {
            // Seharusnya ini tidak terjadi jika input nama_kantong dan nama_ploting benar
            return redirect()->back()->withErrors(['msg' => 'Ploting Infra tidak ditemukan.']);
        }

        // 2. Cek apakah task kustom ini sudah ada di ploting yang sama
        $isTaskExist = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->where('nama_kantong', $nama_kantong)
            ->where('nama_gate', $nama_ploting)
            ->where('task', $task_name)
            ->exists();

        if ($isTaskExist) {
            return redirect()->back()->withErrors(['msg' => "Task '{$task_name}' sudah ada di ploting ini."]);
        }

        // 3. Buat dan simpan task baru
        TaskV2::create([
            'project_code' => $project_code,
            'nama_kantong' => $existingPlotingTask->nama_kantong, // Ambil dari referensi
            'tipe_gate'    => 'INFRA', // Pasti INFRA
            'nama_gate'    => $existingPlotingTask->nama_gate, // ini adalah 'nama_ploting'
            'nama'         => $existingPlotingTask->nama, // Warisi sub-tipe (PM/PK/OFFICE)
            'ip'           => null,
            'task'         => $task_name, // Nama task baru dari input
            'status'       => 'Belum Dikerjakan', // Status awal
            'executor'     => Auth::user()->name,
            'start_date'   => $existingPlotingTask->start_date, // Warisi timeline
            'end_date'     => $existingPlotingTask->end_date, // Warisi timeline
            'created_at'   => now(),
            'updated_at'   => now()
        ]);

        return redirect()->back()->with('success', 'Task kustom "' . $task_name . '" berhasil ditambahkan ke ploting ' . $existingPlotingTask->nama_gate . '.');
    }
    public function updateGroupName(Request $request, $project_code)
    {
        $request->validate([
            'old_group_name' => 'required|string',
            'new_group_name' => 'required|string|max:255',
            'group_type'     => 'required|string|in:PM,PK,OFFICE',
        ]);

        try {
            // Cek apakah nama baru sudah ada di tipe yang sama
            $exists = TaskV2::where('project_code', $project_code)
                ->where('tipe_gate', $request->group_type)
                ->where('nama_kantong', $request->new_group_name)
                ->exists();

            if ($exists) {
                return redirect()->back()->withErrors(['msg' => 'Nama kantong "' . $request->new_group_name . '" sudah ada.']);
            }

            // Lakukan Update berdasarkan tipe_gate
            TaskV2::where('project_code', $project_code)
                ->where('tipe_gate', $request->group_type)
                ->where('nama_kantong', $request->old_group_name)
                ->update(['nama_kantong' => $request->new_group_name]);

            return redirect()->back()->with('success', 'Nama kantong berhasil diubah menjadi "' . $request->new_group_name . '".');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['msg' => 'Gagal mengubah nama kantong: ' . $e->getMessage()]);
        }
    }
    public function destroyGroup(Request $request, $project_code)
    {
        $request->validate([
            'group_name' => 'required|string',
            'group_type' => 'required|string|in:PM,PK,OFFICE',
        ]);

        try {
            TaskV2::where('project_code', $project_code)
                ->where('tipe_gate', $request->group_type)
                ->where('nama_kantong', $request->group_name)
                ->delete();

            return redirect()->back()->with('success', 'Kantong "' . $request->group_name . '" beserta semua task-nya berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['msg' => 'Gagal menghapus kantong: ' . $e->getMessage()]);
        }
    }
}
