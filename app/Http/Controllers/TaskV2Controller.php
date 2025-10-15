<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\TaskV2;
use App\Models\TaskHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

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
        return view('add_kantong_pm_pk', compact('project_code', 'project', 'type'));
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

        if ($type == 'pm') {
            $request->validate(['kantong_pm.*' => 'nullable|string|max:255']);
            $kantong_pm = array_filter($request->input('kantong_pm', []));
        } else { // type == 'pk'
            $request->validate(['kantong_pk.*' => 'nullable|string|max:255']);
            $kantong_pk = array_filter($request->input('kantong_pk', []));
        }

        if (empty($kantong_pm) && empty($kantong_pk)) {
            return redirect()->back()->withErrors(['msg' => 'Harap isi setidaknya satu kantong.'])->withInput();
        }

        $kantongData = [
            'pm' => $kantong_pm,
            'pk' => $kantong_pk,
        ];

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

        // Daftar standar task yang akan dibuat untuk setiap gate
        $tasksList = [
            'DESPENSER',
            'CPU',
            'INTERCOM',
            'PA2KIT',
            'PRINTER',
            'READER RFID',
            'BARCODE',
            'SPEAKER & AMPLY',
            'UPS',
            'MONITOR',
            'TIANG CAMERA NOPOL',
            'HOUSING',
            'CAM NOPOL',
            'CAM WAJAH',
            'STATUS LPR',
            'STATUS WUZZ',
            'STATUS VO',
            'STATUS INET',
            'DISPLAY TARIF',
            'BOOMGATE',
            'STATUS GATE',
        ];

        $tasksToInsert = [];
        $now = now();

        // Proses Pintu Masuk (PM)
        if (isset($accessData['pm'])) {
            foreach ($accessData['pm'] as $nama_kantong => $jenisKendaraan) {
                if (isset($jenisKendaraan['jenis'])) {
                    foreach ($jenisKendaraan['jenis'] as $index => $jenis) {
                        $jumlah = $jenisKendaraan['jumlah'][$index] ?? 1;
                        for ($i = 1; $i <= $jumlah; $i++) {
                            $nama_gate = "PM {$jenis} {$i}";
                            foreach ($tasksList as $taskName) {
                                $tasksToInsert[] = [
                                    'project_code' => $project_code,
                                    'nama_kantong' => $nama_kantong,
                                    'tipe_gate' => 'PM',
                                    'nama_gate' => $nama_gate,
                                    'task' => $taskName,
                                    'status' => 'Belum Dikerjakan',
                                    'created_at' => $now,
                                    'updated_at' => $now,
                                ];
                            }
                        }
                    }
                }
            }
        }

        // Proses Pintu Keluar (PK)
        if (isset($accessData['pk'])) {
            foreach ($accessData['pk'] as $nama_kantong => $jenisKendaraan) {
                if (isset($jenisKendaraan['jenis'])) {
                    foreach ($jenisKendaraan['jenis'] as $index => $jenis) {
                        $jumlah = $jenisKendaraan['jumlah'][$index] ?? 1;
                        for ($i = 1; $i <= $jumlah; $i++) {
                            $nama_gate = "PK {$jenis} {$i}";
                            foreach ($tasksList as $taskName) {
                                $tasksToInsert[] = [
                                    'project_code' => $project_code,
                                    'nama_kantong' => $nama_kantong,
                                    'tipe_gate' => 'PK',
                                    'nama_gate' => $nama_gate,
                                    'task' => $taskName,
                                    'status' => 'Belum Dikerjakan',
                                    'created_at' => $now,
                                    'updated_at' => $now,
                                ];
                            }
                        }
                    }
                }
            }
        }

        if (!empty($tasksToInsert)) {
            TaskV2::insert($tasksToInsert);
        }

        // Hapus data dari session setelah selesai
        Session::forget('kantong_data_' . $project_code);

        $project_name = $project->project_name;
        return redirect()->route('location.page', ['project_name' => $project_name])
            ->with('success', 'Semua tugas berhasil dibuat.');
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

        // 1. Cari nomor gate terakhir untuk jenis kendaraan ini
        $existingGates = TaskV2::where('project_code', $project_code)
            ->where('nama_kantong', $nama_kantong)
            ->where('tipe_gate', $tipe_gate)
            ->where('nama_gate', 'LIKE', "{$tipe_gate} {$jenis} %")
            ->pluck('nama_gate');

        $lastNumber = 0;
        foreach ($existingGates as $gateName) {
            if (preg_match('/(\d+)$/', $gateName, $matches)) {
                $number = (int) $matches[1];
                if ($number > $lastNumber) {
                    $lastNumber = $number;
                }
            }
        }

        // 2. Siapkan data task baru
        $tasksList = [
            'DESPENSER',
            'CPU',
            'INTERCOM',
            'PA2KIT',
            'PRINTER',
            'READER RFID',
            'BARCODE',
            'SPEAKER & AMPLY',
            'UPS',
            'MONITOR',
            'TIANG CAMERA NOPOL',
            'HOUSING',
            'CAM NOPOL',
            'CAM WAJAH',
            'STATUS LPR',
            'STATUS WUZZ',
            'STATUS VO',
            'STATUS INET',
            'DISPLAY TARIF',
            'BOOMGATE',
            'STATUS GATE',
        ];

        $tasksToInsert = [];
        $now = now();
        $startNumber = $lastNumber + 1;
        $endNumber = $lastNumber + $jumlah;

        for ($i = $startNumber; $i <= $endNumber; $i++) {
            $nama_gate = "{$tipe_gate} {$jenis} {$i}";
            foreach ($tasksList as $taskName) {
                $tasksToInsert[] = [
                    'project_code' => $project_code,
                    'nama_kantong' => $nama_kantong,
                    'tipe_gate'    => $tipe_gate,
                    'nama_gate'    => $nama_gate,
                    'task'         => $taskName,
                    'status'       => 'Belum Dikerjakan',
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ];
            }
        }

        // 3. Masukkan data ke database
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
        $request->validate([
            'nama' => 'required|string|max:255',
            'ip'   => 'required|string|max:255',
        ]);

        $officeTasksList = [
            'PC',
            'MONITOR',
            'LCD CCTV',
            'MONITOR TOUCH',
            'KEYBOARD',
            'MOUSE',
            'PRINTER',
            'READER',
            'YEASTAR/Grandstream',
            'FANVIL',
            'NVR'
        ];

        $now = now();

        foreach ($officeTasksList as $taskName) {
            TaskV2::create([
                'project_code' => $project_code,
                'tipe_gate'    => 'OFFICE',
                'nama'         => $request->input('nama'),
                'ip'           => $request->input('ip'),
                'task'         => $taskName,
                'status'       => 'Belum Dikerjakan',
                'executor'     => Auth::user()->name,
                'created_at'   => $now,
                'updated_at'   => $now,
            ]);
        }

        return redirect()->back()->with('success', 'Baris Office Asset ' . $request->input('nama') . ' berhasil ditambahkan.');
    }

    /**
     * Memperbarui status dan data lain dari sebuah task.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $request->validate([
            'id_task' => 'required|integer|exists:tasks_v2,id_task',
            'status' => 'required|string|in:Belum Dikerjakan,Terpasang,Aktif,Belum Aktif,Tidak Pakai,Terseting Belum Terpasang',
            'executor' => 'required|string|max:255', // Validasi untuk executor
            'bukti_pekerjaan' => 'nullable|file|image|max:15120',
            'notes' => 'nullable|string',
            'outstanding' => 'nullable|string',
        ]);

        $task = TaskV2::find($request->input('id_task'));
        if (!$task) {
            return redirect()->back()->withErrors(['msg' => 'Tugas tidak ditemukan.']);
        }

        TaskHistory::create([
            'task_v2_id'  => $task->id_task,
            'executor'    => $request->input('executor'), // Ambil dari input
            'status'      => $request->input('status'),
            'notes'       => $request->input('notes'),
            'outstanding' => $request->input('outstanding'),
        ]);

        $task->status = $request->input('status');
        $task->notes = $request->input('notes');
        $task->outstanding = $request->input('outstanding');
        $task->executor = $request->input('executor'); // Ambil dari input

        if ($request->hasFile('bukti_pekerjaan')) {
            if ($task->bukti_pekerjaan) {
                Storage::disk('public')->delete('bukti_pekerjaan/' . $task->bukti_pekerjaan);
            }
            $filePath = $request->file('bukti_pekerjaan')->store('bukti_pekerjaan', 'public');
            $task->bukti_pekerjaan = basename($filePath);
        }

        $task->save();

        return redirect()->back()->with('success', 'Tugas ' . $task->task . ' berhasil diperbarui.');
    }

    // START: METHOD BARU UNTUK UPDATE INFO OFFICE
    /**
     * Memperbarui nama dan IP untuk semua task dalam satu grup office.
     *
     * @param \Illuminate\Http\Request $request
     * @param string $project_code
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateOfficeInfo(Request $request, $project_code)
    {
        $request->validate([
            'old_nama' => 'required|string|max:255',
            'nama'     => 'required|string|max:255',
            'ip'       => 'required|string|max:255',
        ]);

        $tasks = TaskV2::where('project_code', $project_code)
            ->where('nama', $request->input('old_nama'))
            ->where('tipe_gate', 'OFFICE')
            ->get();

        if ($tasks->isEmpty()) {
            return redirect()->back()->withErrors(['msg' => 'Office asset tidak ditemukan.']);
        }

        $old_ip = $tasks->first()->ip;

        foreach ($tasks as $task) {
            $task->nama = $request->input('nama');
            $task->ip = $request->input('ip');
            $task->save();
        }

        return redirect()->back()->with('success', 'Informasi Office Asset berhasil diperbarui.');
    }
    // END: METHOD BARU UNTUK UPDATE INFO OFFICE

    // START: METHOD BARU UNTUK UPDATE INFO GATE (PM/PK)
    /**
     * Memperbarui nama gate (PC Name) dan IP untuk semua task dalam satu grup gate.
     *
     * @param \Illuminate\Http\Request $request
     * @param string $project_code
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateGateInfo(Request $request, $project_code)
    {
        $request->validate([
            'old_nama_gate' => 'required|string|max:255',
            'nama_gate'     => 'required|string|max:255',
            'ip_address'    => 'nullable|string|max:255',
            'nama_kantong'  => 'required|string|max:255', // [FIX] Validasi untuk nama_kantong
        ]);

        $tasks = TaskV2::where('project_code', $project_code)
            ->where('nama_gate', $request->input('old_nama_gate'))
            ->where('nama_kantong', $request->input('nama_kantong')) // [FIX] Tambahkan kondisi where untuk nama_kantong
            ->whereIn('tipe_gate', ['PM', 'PK'])
            ->get();

        if ($tasks->isEmpty()) {
            return redirect()->back()->withErrors(['msg' => 'Gate tidak ditemukan pada kantong yang spesifik.']);
        }

        $new_ip = $request->input('ip_address');

        foreach ($tasks as $task) {
            $task->nama_gate = $request->input('nama_gate');
            $task->ip = $new_ip; // Update IP Address
            $task->save();
        }

        return redirect()->back()->with('success', 'Informasi Gate berhasil diperbarui.');
    }
    // END: METHOD BARU UNTUK UPDATE INFO GATE (PM/PK)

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
                'outstanding' => $history->outstanding ?? '-',
            ];
        });

        return response()->json($formattedHistories);
    }

    public function getProjectHistory($project_code)
    {
        $histories = TaskHistory::with('taskV2')
            ->whereHas('taskV2', function ($query) use ($project_code) {
                $query->where('project_code', $project_code);
            })
            ->orderBy('created_at', 'asc')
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
                'outstanding' => $history->outstanding ?? '-',
            ];
        });

        return response()->json($formattedHistories);
    }
    public function destroyOfficeTask(Request $request, $project_code)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        TaskV2::where('project_code', $project_code)
            ->where('nama', $request->input('nama'))
            ->where('tipe_gate', 'OFFICE')
            ->delete();

        return redirect()->back()->with('success', 'Baris Office Asset ' . $request->input('nama') . ' berhasil dihapus.');
    }

    /**
     * BARU: Menghapus satu baris gate beserta semua task-nya.
     *
     * @param \Illuminate\Http\Request $request
     * @param string $project_code
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroyGate(Request $request, $project_code)
    {
        $request->validate([
            'nama_gate' => 'required|string|max:255',
        ]);

        $nama_gate = $request->input('nama_gate');

        TaskV2::where('project_code', $project_code)
            ->where('nama_gate', $nama_gate)
            ->delete();

        return redirect()->back()->with('success', 'Gate ' . $nama_gate . ' beserta semua tugasnya berhasil dihapus.');
    }
}
