<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\TaskV2; // Menggunakan model TaskV2 berdasarkan file Anda
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

// [BARU] Ditambahkan untuk membuat kartu Kanban
use App\Models\Board;
use App\Models\Division;
use Illuminate\Support\Str;

class ProjectInfraController extends Controller
{
    /**
     * Membuat project baru jika belum ada, atau menggunakan project yang sudah ada.
     * Setelah itu, menambahkan task baru dengan tipe 'INFRA'.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createOrUseProjectAndTask(Request $request)
    {
        // 1. Validasi input
        try {
            $validated = $request->validate([
                'nama_lokasi' => 'required|string|max:255',
                'kode_lokasi' => 'required|string|max:255',
                'task_name'   => 'required|string|max:255',
                'project_type' => 'required|string|max:255',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'failed validation',
                'errors' => $e->errors(),
            ], 422);
        }

        DB::beginTransaction();
        try {
            // 2. Cari atau buat project
            $project = Project::firstOrCreate(
                ['project_code' => $validated['kode_lokasi']],
                [
                    'project_name' => $validated['nama_lokasi'],
                    'project_type' => $validated['project_type'],
                    'status' => 'New Project'
                ]
            );

            // --- [MODIFIKASI DIMULAI DARI SINI] ---

            // 3. Cek apakah Group/Kantong dengan nama ini SUDAH ADA di project ini?
            $existingTask = TaskV2::where('project_code', $project->project_code)
                ->where('tipe_gate', 'INFRA')
                ->where('nama_gate', $validated['task_name'])
                ->where('task', null) // Pastikan ini adalah Header/Group
                ->first();

            if ($existingTask) {
                // SKENARIO A: Jika sudah ada, jangan buat baru. Gunakan yang lama.
                // Ini mencegah duplikasi di tampilan kartu.
                DB::commit(); // Commit project creation jika ada

                return response()->json([
                    'success' => true,
                    'message' => 'Task already exists',
                    'data' => [
                        'project_code' => $project->project_code,
                        'project_type' => $project->project_type,
                        'id_task' => $existingTask->id_task,
                        'nama_gate' => $existingTask->nama_gate,
                        'tipe_gate' => $existingTask->tipe_gate,
                        'is_existing' => true // Flag untuk memberitahu frontend
                    ]
                ], 200);
            }

            // 4. Jika belum ada, baru Buat task (Group) baru
            $task = TaskV2::create([
                'project_code' => $project->project_code,
                'nama_kantong' => null,
                'tipe_gate' => 'INFRA',
                'nama_gate' => $validated['task_name'],
                'nama' => null,
                'ip' => null,
                'task' => null,
                'bukti_pekerjaan' => null,
                'status' => 'Belum Dikerjakan',
                'notes' => null,
                'outstanding' => null,
                'start_date' => null,
                'end_date' => null,
            ]);

            // --- [MODIFIKASI BERAKHIR DI SINI] ---

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Project and task processed successfully.',
                'data' => [
                    'project_code' => $project->project_code,
                    'project_type' => $project->project_type,
                    'id_task' => $task->id_task,
                    'nama_gate' => $task->nama_gate,
                    'tipe_gate' => $task->tipe_gate,
                    'is_existing' => false
                ]
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in createOrUseProjectAndTask: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses permintaan: ' . $e->getMessage(),
            ], 500);
        }
    }


    /**
     * [BARU] Menambahkan sub-task ke grup pengerjaan existing.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $project_code
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeExistingTask(Request $request, $project_code)
    {
        // 1. Validasi
        $validated = $request->validate([
            'nama_gate' => 'required|string|max:255',
            'task_name' => 'required|string|max:255',
        ]);

        // 2. Cari header task untuk duplikasi data (timeline, dll)
        $headerTask = TaskV2::where('project_code', $project_code)
            ->where('nama_gate', $validated['nama_gate'])
            ->where('task', null)
            ->first();

        // 3. Buat task baru
        try {
            TaskV2::create([
                'project_code' => $project_code,
                'nama_kantong' => $headerTask ? $headerTask->nama_kantong : null, // Ambil dari header
                'tipe_gate' => 'INFRA', // Tetap INFRA
                'nama_gate' => $validated['nama_gate'], // Nama grup
                'nama' => $headerTask ? $headerTask->nama : null, // Ambil dari header
                'ip' => null,
                'task' => $validated['task_name'], // Nama sub-task baru
                'bukti_pekerjaan' => null,
                'status' => 'Belum Dikerjakan', // Status default
                'notes' => null,
                'outstanding' => null,
                'start_date' => $headerTask ? $headerTask->start_date : null, // Ambil dari header
                'end_date' => $headerTask ? $headerTask->end_date : null, // Ambil dari header
            ]);

            return redirect()->back()->with('success', 'Task "' . $validated['task_name'] . '" berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('Error in storeExistingTask: ' . $e->getMessage());
            return redirect()->back()->withErrors(['msg' => 'Gagal menambahkan task. Terjadi kesalahan.']);
        }
    }
    public function storePanelGroup(Request $request, $project_code)
    {
        // 1. Validasi
        $validated = $request->validate([
            'group_name' => 'required|string|max:255',
        ]);

        // 2. Cek duplikat group
        $isExist = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->where('nama', 'PANEL')
            ->where('nama_gate', $validated['group_name'])
            ->exists();

        if ($isExist) {
            return redirect()->back()->withErrors(['msg' => 'Nama group "' . $validated['group_name'] . '" sudah ada.']);
        }

        // 3. Ambil timeline dari task infra lain
        $anyInfraTask = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->first();

        // 4. Buat header task (grup) baru
        try {
            TaskV2::create([
                'project_code' => $project_code,
                'nama_kantong' => 'Panel', // Kantong default untuk tipe ini
                'tipe_gate' => 'INFRA',
                'nama_gate' => $validated['group_name'], // Nama grup
                'nama' => 'PANEL', // Sub-tipe 'PANEL'
                'ip' => null,
                'task' => null, // null menandakan ini adalah grup
                'bukti_pekerjaan' => null,
                'status' => 'Belum Dikerjakan', // Status default
                'notes' => null,
                'outstanding' => null,
                'executor' => Auth::user()->name,
                'start_date' => $anyInfraTask ? $anyInfraTask->start_date : now(), // Ambil dari task lain atau default
                'end_date' => $anyInfraTask ? $anyInfraTask->end_date : now(), // Ambil dari task lain atau default
            ]);

            // [LOGIC BARU] Buat kartu Kanban
            $this->createOrUpdateAssemblyCard(
                $project_code,
                'Pengerjaan Infra PANEL', // Judul Kartu
                $anyInfraTask ? $anyInfraTask->start_date : now(), // start_date
                $anyInfraTask ? $anyInfraTask->end_date : now(), // end_date
                'INFRA',      // tipe_gate
                false,        // isUpdateOnly
                'Infrastructure', // Nama Divisi
                'PANEL'       // subType
            );

            return redirect()->back()->with('success', 'Grup "' . $validated['group_name'] . '" berhasil dibuat.');
        } catch (\Exception $e) {
            Log::error('Error in storePanelGroup: ' . $e->getMessage());
            return redirect()->back()->withErrors(['msg' => 'Gagal membuat grup. Terjadi kesalahan.']);
        }
    }
    public function storePanelTask(Request $request, $project_code)
    {
        // 1. Validasi
        $validated = $request->validate([
            'nama_gate' => 'required|string|max:255', // Ini adalah nama grup
            'task_name' => 'required|string|max:255', // Ini adalah nama sub-task
        ]);

        // 2. Cari header task (grup) untuk duplikasi data
        $headerTask = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->where('nama', 'PANEL')
            ->where('nama_gate', $validated['nama_gate'])
            ->where('task', null)
            ->first();

        if (!$headerTask) {
            return redirect()->back()->withErrors(['msg' => 'Grup ' . $validated['nama_gate'] . ' tidak ditemukan.']);
        }

        // 3. Buat sub-task baru
        try {
            TaskV2::create([
                'project_code' => $project_code,
                'nama_kantong' => $headerTask->nama_kantong,
                'tipe_gate' => 'INFRA',
                'nama_gate' => $validated['nama_gate'], // Nama grup
                'nama' => 'PANEL', // Sub-tipe 'PANEL'
                'ip' => null,
                'task' => $validated['task_name'], // Nama sub-task baru
                'bukti_pekerjaan' => null,
                'status' => 'Belum Dikerjakan', // Status default
                'notes' => null,
                'outstanding' => null,
                'executor' => Auth::user()->name,
                'start_date' => $headerTask->start_date, // Ambil dari header
                'end_date' => $headerTask->end_date, // Ambil dari header
            ]);

            return redirect()->back()->with('success', 'Task "' . $validated['task_name'] . '" berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('Error in storePanelTask: ' . $e->getMessage());
            return redirect()->back()->withErrors(['msg' => 'Gagal menambahkan task. Terjadi kesalahan.']);
        }
    }
    public function storeBackboneGroup(Request $request, $project_code)
    {
        // 1. Validasi
        $validated = $request->validate([
            'group_name' => 'required|string|max:255',
        ]);

        // 2. Cek duplikat group
        $isExist = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->where('nama', 'BACKBONE') // Beda di sini
            ->where('nama_gate', $validated['group_name'])
            ->exists();

        if ($isExist) {
            return redirect()->back()->withErrors(['msg' => 'Nama group "' . $validated['group_name'] . '" sudah ada.']);
        }

        // 3. Ambil timeline dari task infra lain
        $anyInfraTask = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->first();

        // 4. Buat header task (grup) baru
        try {
            TaskV2::create([
                'project_code' => $project_code,
                'nama_kantong' => 'Backbone', // Beda di sini
                'tipe_gate' => 'INFRA',
                'nama_gate' => $validated['group_name'],
                'nama' => 'BACKBONE', // Beda di sini
                'ip' => null,
                'task' => null,
                'bukti_pekerjaan' => null,
                'status' => 'Belum Dikerjakan',
                'notes' => null,
                'outstanding' => null,
                'executor' => Auth::user()->name,
                'start_date' => $anyInfraTask ? $anyInfraTask->start_date : now(),
                'end_date' => $anyInfraTask ? $anyInfraTask->end_date : now(),
            ]);

            // [LOGIC BARU] Buat kartu Kanban
            $this->createOrUpdateAssemblyCard(
                $project_code,
                'Pengerjaan Infra BACKBONE', // Judul Kartu
                $anyInfraTask ? $anyInfraTask->start_date : now(),
                $anyInfraTask ? $anyInfraTask->end_date : now(),
                'INFRA',
                false,
                'Infrastructure',
                'BACKBONE' // subType
            );

            return redirect()->back()->with('success', 'Grup Backbone "' . $validated['group_name'] . '" berhasil dibuat.');
        } catch (\Exception $e) {
            Log::error('Error in storeBackboneGroup: ' . $e->getMessage());
            return redirect()->back()->withErrors(['msg' => 'Gagal membuat grup. Terjadi kesalahan.']);
        }
    }
    public function storeBackboneTask(Request $request, $project_code)
    {
        // 1. Validasi
        $validated = $request->validate([
            'nama_gate' => 'required|string|max:255',
            'task_name' => 'required|string|max:255',
        ]);

        // 2. Cari header task (grup) untuk duplikasi data
        $headerTask = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->where('nama', 'BACKBONE') // Beda di sini
            ->where('nama_gate', $validated['nama_gate'])
            ->where('task', null)
            ->first();

        if (!$headerTask) {
            return redirect()->back()->withErrors(['msg' => 'Grup ' . $validated['nama_gate'] . ' tidak ditemukan.']);
        }

        // 3. Buat sub-task baru
        try {
            TaskV2::create([
                'project_code' => $project_code,
                'nama_kantong' => $headerTask->nama_kantong,
                'tipe_gate' => 'INFRA',
                'nama_gate' => $validated['nama_gate'],
                'nama' => 'BACKBONE', // Beda di sini
                'ip' => null,
                'task' => $validated['task_name'],
                'bukti_pekerjaan' => null,
                'status' => 'Belum Dikerjakan',
                'notes' => null,
                'outstanding' => null,
                'executor' => Auth::user()->name,
                'start_date' => $headerTask->start_date,
                'end_date' => $headerTask->end_date,
            ]);

            return redirect()->back()->with('success', 'Task Backbone "' . $validated['task_name'] . '" berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('Error in storeBackboneTask: ' . $e->getMessage());
            return redirect()->back()->withErrors(['msg' => 'Gagal menambahkan task. Terjadi kesalahan.']);
        }
    }
    public function storeAspalGroup(Request $request, $project_code)
    {
        // 1. Validasi
        $validated = $request->validate([
            'group_name' => 'required|string|max:255',
        ]);

        // 2. Cek duplikat group
        $isExist = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->where('nama', 'ASPAL') // Beda di sini
            ->where('nama_gate', $validated['group_name'])
            ->exists();

        if ($isExist) {
            return redirect()->back()->withErrors(['msg' => 'Nama group "' . $validated['group_name'] . '" sudah ada.']);
        }

        // 3. Ambil timeline dari task infra lain
        $anyInfraTask = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->first();

        // 4. Buat header task (grup) baru
        try {
            TaskV2::create([
                'project_code' => $project_code,
                'nama_kantong' => 'Aspal', // Beda di sini
                'tipe_gate' => 'INFRA',
                'nama_gate' => $validated['group_name'],
                'nama' => 'ASPAL', // Beda di sini
                'ip' => null,
                'task' => null,
                'bukti_pekerjaan' => null,
                'status' => 'Belum Dikerjakan',
                'notes' => null,
                'outstanding' => null,
                'executor' => Auth::user()->name,
                'start_date' => $anyInfraTask ? $anyInfraTask->start_date : now(),
                'end_date' => $anyInfraTask ? $anyInfraTask->end_date : now(),
            ]);

            // [LOGIC BARU] Buat kartu Kanban
            $this->createOrUpdateAssemblyCard(
                $project_code,
                'Pengerjaan Infra ASPAL', // Judul Kartu
                $anyInfraTask ? $anyInfraTask->start_date : now(),
                $anyInfraTask ? $anyInfraTask->end_date : now(),
                'INFRA',
                false,
                'Infrastructure',
                'ASPAL' // subType
            );

            return redirect()->back()->with('success', 'Grup Aspal "' . $validated['group_name'] . '" berhasil dibuat.');
        } catch (\Exception $e) {
            Log::error('Error in storeAspalGroup: ' . $e->getMessage());
            return redirect()->back()->withErrors(['msg' => 'Gagal membuat grup. Terjadi kesalahan.']);
        }
    }
    public function storeAspalTask(Request $request, $project_code)
    {
        // 1. Validasi
        $validated = $request->validate([
            'nama_gate' => 'required|string|max:255',
            'task_name' => 'required|string|max:255',
        ]);

        // 2. Cari header task (grup) untuk duplikasi data
        $headerTask = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->where('nama', 'ASPAL') // Beda di sini
            ->where('nama_gate', $validated['nama_gate'])
            ->where('task', null)
            ->first();

        if (!$headerTask) {
            return redirect()->back()->withErrors(['msg' => 'Grup ' . $validated['nama_gate'] . ' tidak ditemukan.']);
        }

        // 3. Buat sub-task baru
        try {
            TaskV2::create([
                'project_code' => $project_code,
                'nama_kantong' => $headerTask->nama_kantong,
                'tipe_gate' => 'INFRA',
                'nama_gate' => $validated['nama_gate'],
                'nama' => 'ASPAL', // Beda di sini
                'ip' => null,
                'task' => $validated['task_name'],
                'bukti_pekerjaan' => null,
                'status' => 'Belum Dikerjakan',
                'notes' => null,
                'outstanding' => null,
                'executor' => Auth::user()->name,
                'start_date' => $headerTask->start_date,
                'end_date' => $headerTask->end_date,
            ]);

            return redirect()->back()->with('success', 'Task Aspal "' . $validated['task_name'] . '" berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('Error in storeAspalTask: ' . $e->getMessage());
            return redirect()->back()->withErrors(['msg' => 'Gagal menambahkan task. Terjadi kesalahan.']);
        }
    }
    public function storeBongkarExistingGroup(Request $request, $project_code)
    {
        // 1. Validasi
        $validated = $request->validate([
            'group_name' => 'required|string|max:255',
        ]);

        // 2. Cek duplikat group
        $isExist = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->where('nama', 'BONGKAR') // Beda di sini
            ->where('nama_gate', $validated['group_name'])
            ->exists();

        if ($isExist) {
            return redirect()->back()->withErrors(['msg' => 'Nama group "' . $validated['group_name'] . '" sudah ada.']);
        }

        // 3. Ambil timeline dari task infra lain
        $anyInfraTask = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->first();

        // 4. Buat header task (grup) baru
        try {
            TaskV2::create([
                'project_code' => $project_code,
                'nama_kantong' => 'Bongkar', // Beda di sini
                'tipe_gate' => 'INFRA',
                'nama_gate' => $validated['group_name'],
                'nama' => 'BONGKAR', // Beda di sini
                'ip' => null,
                'task' => null,
                'bukti_pekerjaan' => null,
                'status' => 'Belum Dikerjakan',
                'notes' => null,
                'outstanding' => null,
                'executor' => Auth::user()->name,
                'start_date' => $anyInfraTask ? $anyInfraTask->start_date : now(),
                'end_date' => $anyInfraTask ? $anyInfraTask->end_date : now(),
            ]);

            // [LOGIC BARU] Buat kartu Kanban
            $this->createOrUpdateAssemblyCard(
                $project_code,
                'Pengerjaan Infra BONGKAR', // Judul Kartu
                $anyInfraTask ? $anyInfraTask->start_date : now(),
                $anyInfraTask ? $anyInfraTask->end_date : now(),
                'INFRA',
                false,
                'Infrastructure',
                'BONGKAR' // subType
            );

            return redirect()->back()->with('success', 'Grup Bongkar Existing "' . $validated['group_name'] . '" berhasil dibuat.');
        } catch (\Exception $e) {
            Log::error('Error in storeBongkarExistingGroup: ' . $e->getMessage());
            return redirect()->back()->withErrors(['msg' => 'Gagal membuat grup. Terjadi kesalahan.']);
        }
    }
    public function storeBongkarExistingTask(Request $request, $project_code)
    {
        // 1. Validasi
        $validated = $request->validate([
            'nama_gate' => 'required|string|max:255',
            'task_name' => 'required|string|max:255',
        ]);

        // 2. Cari header task (grup) untuk duplikasi data
        $headerTask = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->where('nama', 'BONGKAR') // Beda di sini
            ->where('nama_gate', $validated['nama_gate'])
            ->where('task', null)
            ->first();

        if (!$headerTask) {
            return redirect()->back()->withErrors(['msg' => 'Grup ' . $validated['nama_gate'] . ' tidak ditemukan.']);
        }

        // 3. Buat sub-task baru
        try {
            TaskV2::create([
                'project_code' => $project_code,
                'nama_kantong' => $headerTask->nama_kantong,
                'tipe_gate' => 'INFRA',
                'nama_gate' => $validated['nama_gate'],
                'nama' => 'BONGKAR', // Beda di sini
                'ip' => null,
                'task' => $validated['task_name'],
                'bukti_pekerjaan' => null,
                'status' => 'Belum Dikerjakan',
                'notes' => null,
                'outstanding' => null,
                'executor' => Auth::user()->name,
                'start_date' => $headerTask->start_date,
                'end_date' => $headerTask->end_date,
            ]);

            return redirect()->back()->with('success', 'Task Bongkar Existing "' . $validated['task_name'] . '" berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('Error in storeBongkarExistingTask: ' . $e->getMessage());
            return redirect()->back()->withErrors(['msg' => 'Gagal menambahkan task. Terjadi kesalahan.']);
        }
    }
    public function destroyGroup(Request $request, $project_code)
    {
        $validated = $request->validate([
            'group_name' => 'required|string|max:255',
            'group_type' => 'required|string|in:PANEL,BACKBONE,ASPAL,BONGKAR',
        ]);

        try {
            // Hapus header task (task == null) DAN semua child task (task != null)
            TaskV2::where('project_code', $project_code)
                ->where('tipe_gate', 'INFRA')
                ->where('nama', $validated['group_type']) // PANEL, BACKBONE, dll.
                ->where('nama_gate', $validated['group_name'])
                ->delete();

            // [TODO] Idealnya, kita juga harus menghapus kartu Kanban di sini.
            // Namun, itu memerlukan logika untuk *menemukan* kartu tersebut di semua list.
            // Untuk saat ini, kita hanya menghapus task-nya.

            return redirect()->back()->with('success', 'Group "' . $validated['group_name'] . '" beserta semua task-nya berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Error in destroyGroup: ' . $e->getMessage());
            return redirect()->back()->withErrors(['msg' => 'Gagal menghapus group. Terjadi kesalahan.']);
        }
    }


    // ===============================================================================
    // [LOGIC BARU] FUNGSI INI DICOPY DARI TaskV2Controller
    // UNTUK MEMBUAT KARTU KANBAN OTOMATIS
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

            $divisionModel = Division::where('division', $divisionName)->first();
            if (!$divisionModel) return;

            $boardData = $board->data;
            $divisionIndex = -1;
            foreach ($boardData['divisions'] as $key => $division) {
                if ($division['id_division'] == $divisionModel->id_division) {
                    $divisionIndex = $key;
                    break;
                }
            }

            if ($divisionIndex === -1) return;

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
                if ($toDoListIndex === -1) return;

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
                    'sub_type' => $subType, // Simpan sub-tipe (PM/PK/OFFICE/PANEL...)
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
    public function updateGroupName(Request $request, $project_code)
    {
        // 1. Validasi
        $validated = $request->validate([
            'old_group_name' => 'required|string',
            'new_group_name' => 'required|string|max:255',
            'group_type'     => 'required|string|in:PANEL,BACKBONE,ASPAL,BONGKAR,EXISTING', // Sesuaikan dengan tipe yang ada
        ]);

        // 2. Cek apakah nama baru sudah dipakai di tipe yang sama dalam project ini
        $isExist = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->where('nama', $validated['group_type'] === 'EXISTING' ? null : $validated['group_type']) // Existing biasanya nama=null atau logic lain
            ->where('nama_gate', $validated['new_group_name'])
            ->exists();

        if ($isExist) {
            return redirect()->back()->withErrors(['msg' => 'Nama grup "' . $validated['new_group_name'] . '" sudah ada.']);
        }

        try {
            // 3. Update semua task yang memiliki nama_gate lama & tipe tsb
            // Logic untuk tipe Existing mungkin berbeda (nama == null), sesuaikan jika perlu
            $query = TaskV2::where('project_code', $project_code)
                ->where('tipe_gate', 'INFRA')
                ->where('nama_gate', $validated['old_group_name']);

            if ($validated['group_type'] !== 'EXISTING') {
                $query->where('nama', $validated['group_type']);
            } else {
                // Logic khusus Existing jika 'nama' nya null
                $query->whereNull('nama');
            }

            $query->update(['nama_gate' => $validated['new_group_name']]);

            return redirect()->back()->with('success', 'Nama grup berhasil diubah menjadi "' . $validated['new_group_name'] . '".');
        } catch (\Exception $e) {
            Log::error('Error in updateGroupName: ' . $e->getMessage());
            return redirect()->back()->withErrors(['msg' => 'Gagal mengubah nama grup.']);
        }
    }
}
