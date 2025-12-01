<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\TaskV2;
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
            // [MODIFIKASI] Tentukan status awal berdasarkan project_type
            $initialStatus = strtolower($validated['project_type']) === 'new project' ? 'New Project' : 'On-going';

            // 2. Cari atau buat project
            $project = Project::firstOrCreate(
                ['project_code' => $validated['kode_lokasi']],
                [
                    'project_name' => $validated['nama_lokasi'],
                    'project_type' => $validated['project_type'],
                    'status' => $initialStatus
                ]
            );

            // [MODIFIKASI] Pastikan Board ada
            $this->ensureBoardExists($project);

            // 3. Cek Task
            $existingTask = TaskV2::where('project_code', $project->project_code)
                ->where('tipe_gate', 'INFRA')
                ->where('nama_gate', $validated['task_name'])
                ->where('task', null) // Header/Group
                ->first();

            $taskToProcess = null;

            if ($existingTask) {
                $taskToProcess = $existingTask;
            } else {
                $taskToProcess = TaskV2::create([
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
                    'start_date' => now(),
                    'end_date' => now()->addDays(7),
                ]);
            }

            // 4. Buat Kartu Kanban
            $this->createOrUseAssemblyCard(
                $project->project_code,
                $validated['task_name'],
                now(),
                now()->addDays(7),
                'INFRA',
                false,
                'Infrastructure',
                'INFRA_GENERAL'
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $existingTask
                    ? 'Data lama ditemukan. Board & Kartu Kanban berhasil dibuat/dicek.'
                    : 'Project dan Task baru berhasil dibuat. Kartu Kanban dibuat.',
                'data' => [
                    'project_code' => $project->project_code,
                    'project_type' => $project->project_type,
                    'id_task' => $taskToProcess->id_task,
                    'nama_gate' => $taskToProcess->nama_gate,
                    'tipe_gate' => $taskToProcess->tipe_gate,
                    'is_existing' => (bool)$existingTask
                ]
            ], $existingTask ? 200 : 201);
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
     * [MODIFIKASI] SYNC SPESIFIK: HANYA YANG BUKAN "NEW PROJECT"
     * Digunakan untuk migrasi data lama (existing, migration, dll) ke Kanban.
     */
    public function syncNonNewProjectsToKanban()
    {
        try {
            // 1. Ambil semua Task Header (Group) tipe INFRA
            $existingInfraTasks = TaskV2::where('tipe_gate', 'INFRA')
                ->whereNull('task')
                ->get();

            $processedCount = 0;
            $skippedCount = 0;
            $logs = [];

            foreach ($existingInfraTasks as $task) {
                // Ambil Project terkait
                $project = Project::where('project_code', $task->project_code)->first();

                if ($project) {
                    // [FILTER UTAMA]
                    // Jika project_type adalah "new project" (case insensitive), SKIP.
                    // Kita hanya ingin sync yang tipe "migration", "existing", dll.
                    if (strtolower(trim($project->project_type)) === 'new project') {
                        $skippedCount++;
                        continue;
                    }

                    // 1. Pastikan Board ada (biasanya project lama belum punya board)
                    $this->ensureBoardExists($project);

                    // 2. Buat Kartu Kanban jika belum ada
                    $this->createOrUseAssemblyCard(
                        $project->project_code,
                        $task->nama_gate, // Judul Kartu
                        $task->start_date ?? now(),
                        $task->end_date ?? now()->addDays(7),
                        'INFRA',
                        false, // False = Create if not exists
                        'Infrastructure',
                        'INFRA_SYNC_LEGACY' // Penanda bahwa ini hasil sync data lama
                    );

                    $processedCount++;
                    $logs[] = "Synced [{$project->project_type}]: {$project->project_name} - {$task->nama_gate}";
                }
            }

            return response()->json([
                'success' => true,
                'message' => "Proses Selesai. Disinkronkan: {$processedCount}. Diabaikan (New Project): {$skippedCount}.",
                'logs' => $logs
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error syncing: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Helper: Buat Board jika belum ada
     */
    private function ensureBoardExists($project)
    {
        $existingBoard = Board::where('name', $project->project_name)->exists();

        if (!$existingBoard) {
            $divisions = Division::all();

            $defaultLabels = [
                ['id' => 'label-' . Str::uuid(), 'name' => 'Enhancement', 'color' => '#3b82f6'],
                ['id' => 'label-' . Str::uuid(), 'name' => 'Documentation', 'color' => '#8b5cf6'],
                ['id' => 'label-' . Str::uuid(), 'name' => 'Bug', 'color' => '#ef4444'],
                ['id' => 'label-' . Str::uuid(), 'name' => 'Feature', 'color' => '#10b981']
            ];

            $defaultUnits = ['pcs', 'time', 'set', 'meter', 'unit', 'titik', 'pkg'];

            $boardData = [
                'divisions' => [],
                'timeline' => [],
                'labels' => $defaultLabels,
                'units' => $defaultUnits,
                'target_live_project' => $project->target_live_project,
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

            $creatorId = Auth::id() ?? 1;

            Board::create([
                'name' => $project->project_name,
                'created_by' => $creatorId,
                'data' => $boardData,
            ]);
        }
    }


    /**
     * Helper: Buat Kartu Kanban
     */
    private function createOrUseAssemblyCard($project_code, $cardTitle, $startDate, $endDate, $tipe_gate, $isUpdateOnly = false, $divisionName = 'IT', $subType = null)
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

            if ($cardIndex !== -1) {
                $boardData['divisions'][$divisionIndex]['lists'][$listIndex]['cards'][$cardIndex]['start_date'] = $startDate;
                $boardData['divisions'][$divisionIndex]['lists'][$listIndex]['cards'][$cardIndex]['due_date'] = $endDate;
            } elseif (!$isUpdateOnly) {
                $toDoListIndex = -1;
                foreach ($boardData['divisions'][$divisionIndex]['lists'] as $key => $list) {
                    if (strtolower($list['title']) === 'to do') {
                        $toDoListIndex = $key;
                        break;
                    }
                }
                if ($toDoListIndex === -1) return;

                $actorName = Auth::check() ? Auth::user()->name : 'System/API';

                $newCard = [
                    'id' => (string) Str::uuid(),
                    'title' => $cardTitle,
                    'description' => 'Monitoring progress ' . $cardTitle . ' untuk proyek ' . $project->project_name . ' (' . $project->project_type . ')', // Tambah info tipe
                    'qty' => null,
                    'unit' => null,
                    'members' => [],
                    'labels' => [],
                    'start_date' => $startDate,
                    'due_date' => $endDate,
                    'progress' => 0,
                    'sub_type' => $subType,
                    'is_completed' => false,
                    'comments' => [],
                    'activities' => [['user' => $actorName, 'text' => 'created this card automatically (Sync).', 'timestamp' => now()->toIso8601String()]],
                ];
                array_push($boardData['divisions'][$divisionIndex]['lists'][$toDoListIndex]['cards'], $newCard);
            }

            $board->data = $boardData;
            $board->save();
        } catch (\Exception $e) {
            Log::error("Failed to create/update assembly card for project {$project_code}: " . $e->getMessage());
        }
    }

    // --- FUNGSI LAINNYA TIDAK BERUBAH (StoreExistingTask, StorePanel, dll) ---

    public function storeExistingTask(Request $request, $project_code)
    {
        $validated = $request->validate([
            'nama_gate' => 'required|string|max:255',
            'task_name' => 'required|string|max:255',
        ]);

        $headerTask = TaskV2::where('project_code', $project_code)
            ->where('nama_gate', $validated['nama_gate'])
            ->where('task', null)
            ->first();

        try {
            TaskV2::create([
                'project_code' => $project_code,
                'nama_kantong' => $headerTask ? $headerTask->nama_kantong : null,
                'tipe_gate' => 'INFRA',
                'nama_gate' => $validated['nama_gate'],
                'nama' => $headerTask ? $headerTask->nama : null,
                'ip' => null,
                'task' => $validated['task_name'],
                'bukti_pekerjaan' => null,
                'status' => 'Belum Dikerjakan',
                'notes' => null,
                'outstanding' => null,
                'start_date' => $headerTask ? $headerTask->start_date : null,
                'end_date' => $headerTask ? $headerTask->end_date : null,
            ]);

            return redirect()->back()->with('success', 'Task "' . $validated['task_name'] . '" berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('Error in storeExistingTask: ' . $e->getMessage());
            return redirect()->back()->withErrors(['msg' => 'Gagal menambahkan task. Terjadi kesalahan.']);
        }
    }

    public function storePanelGroup(Request $request, $project_code)
    {
        $validated = $request->validate([
            'group_name' => 'required|string|max:255',
        ]);

        $isExist = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->where('nama', 'PANEL')
            ->where('nama_gate', $validated['group_name'])
            ->exists();

        if ($isExist) {
            return redirect()->back()->withErrors(['msg' => 'Nama group "' . $validated['group_name'] . '" sudah ada.']);
        }

        $anyInfraTask = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->first();

        try {
            TaskV2::create([
                'project_code' => $project_code,
                'nama_kantong' => 'Panel',
                'tipe_gate' => 'INFRA',
                'nama_gate' => $validated['group_name'],
                'nama' => 'PANEL',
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

            $this->createOrUseAssemblyCard(
                $project_code,
                'Pengerjaan Infra PANEL',
                $anyInfraTask ? $anyInfraTask->start_date : now(),
                $anyInfraTask ? $anyInfraTask->end_date : now(),
                'INFRA',
                false,
                'Infrastructure',
                'PANEL'
            );

            return redirect()->back()->with('success', 'Grup "' . $validated['group_name'] . '" berhasil dibuat.');
        } catch (\Exception $e) {
            Log::error('Error in storePanelGroup: ' . $e->getMessage());
            return redirect()->back()->withErrors(['msg' => 'Gagal membuat grup. Terjadi kesalahan.']);
        }
    }

    public function storePanelTask(Request $request, $project_code)
    {
        $validated = $request->validate([
            'nama_gate' => 'required|string|max:255',
            'task_name' => 'required|string|max:255',
        ]);

        $headerTask = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->where('nama', 'PANEL')
            ->where('nama_gate', $validated['nama_gate'])
            ->where('task', null)
            ->first();

        if (!$headerTask) {
            return redirect()->back()->withErrors(['msg' => 'Grup ' . $validated['nama_gate'] . ' tidak ditemukan.']);
        }

        try {
            TaskV2::create([
                'project_code' => $project_code,
                'nama_kantong' => $headerTask->nama_kantong,
                'tipe_gate' => 'INFRA',
                'nama_gate' => $validated['nama_gate'],
                'nama' => 'PANEL',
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

            return redirect()->back()->with('success', 'Task "' . $validated['task_name'] . '" berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('Error in storePanelTask: ' . $e->getMessage());
            return redirect()->back()->withErrors(['msg' => 'Gagal menambahkan task. Terjadi kesalahan.']);
        }
    }

    public function storeBackboneGroup(Request $request, $project_code)
    {
        $validated = $request->validate([
            'group_name' => 'required|string|max:255',
        ]);

        $isExist = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->where('nama', 'BACKBONE')
            ->where('nama_gate', $validated['group_name'])
            ->exists();

        if ($isExist) {
            return redirect()->back()->withErrors(['msg' => 'Nama group "' . $validated['group_name'] . '" sudah ada.']);
        }

        $anyInfraTask = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->first();

        try {
            TaskV2::create([
                'project_code' => $project_code,
                'nama_kantong' => 'Backbone',
                'tipe_gate' => 'INFRA',
                'nama_gate' => $validated['group_name'],
                'nama' => 'BACKBONE',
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

            $this->createOrUseAssemblyCard(
                $project_code,
                'Pengerjaan Infra BACKBONE',
                $anyInfraTask ? $anyInfraTask->start_date : now(),
                $anyInfraTask ? $anyInfraTask->end_date : now(),
                'INFRA',
                false,
                'Infrastructure',
                'BACKBONE'
            );

            return redirect()->back()->with('success', 'Grup Backbone "' . $validated['group_name'] . '" berhasil dibuat.');
        } catch (\Exception $e) {
            Log::error('Error in storeBackboneGroup: ' . $e->getMessage());
            return redirect()->back()->withErrors(['msg' => 'Gagal membuat grup. Terjadi kesalahan.']);
        }
    }

    public function storeBackboneTask(Request $request, $project_code)
    {
        $validated = $request->validate([
            'nama_gate' => 'required|string|max:255',
            'task_name' => 'required|string|max:255',
        ]);

        $headerTask = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->where('nama', 'BACKBONE')
            ->where('nama_gate', $validated['nama_gate'])
            ->where('task', null)
            ->first();

        if (!$headerTask) {
            return redirect()->back()->withErrors(['msg' => 'Grup ' . $validated['nama_gate'] . ' tidak ditemukan.']);
        }

        try {
            TaskV2::create([
                'project_code' => $project_code,
                'nama_kantong' => $headerTask->nama_kantong,
                'tipe_gate' => 'INFRA',
                'nama_gate' => $validated['nama_gate'],
                'nama' => 'BACKBONE',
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
        $validated = $request->validate([
            'group_name' => 'required|string|max:255',
        ]);

        $isExist = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->where('nama', 'ASPAL')
            ->where('nama_gate', $validated['group_name'])
            ->exists();

        if ($isExist) {
            return redirect()->back()->withErrors(['msg' => 'Nama group "' . $validated['group_name'] . '" sudah ada.']);
        }

        $anyInfraTask = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->first();

        try {
            TaskV2::create([
                'project_code' => $project_code,
                'nama_kantong' => 'Aspal',
                'tipe_gate' => 'INFRA',
                'nama_gate' => $validated['group_name'],
                'nama' => 'ASPAL',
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

            $this->createOrUseAssemblyCard(
                $project_code,
                'Pengerjaan Infra ASPAL',
                $anyInfraTask ? $anyInfraTask->start_date : now(),
                $anyInfraTask ? $anyInfraTask->end_date : now(),
                'INFRA',
                false,
                'Infrastructure',
                'ASPAL'
            );

            return redirect()->back()->with('success', 'Grup Aspal "' . $validated['group_name'] . '" berhasil dibuat.');
        } catch (\Exception $e) {
            Log::error('Error in storeAspalGroup: ' . $e->getMessage());
            return redirect()->back()->withErrors(['msg' => 'Gagal membuat grup. Terjadi kesalahan.']);
        }
    }

    public function storeAspalTask(Request $request, $project_code)
    {
        $validated = $request->validate([
            'nama_gate' => 'required|string|max:255',
            'task_name' => 'required|string|max:255',
        ]);

        $headerTask = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->where('nama', 'ASPAL')
            ->where('nama_gate', $validated['nama_gate'])
            ->where('task', null)
            ->first();

        if (!$headerTask) {
            return redirect()->back()->withErrors(['msg' => 'Grup ' . $validated['nama_gate'] . ' tidak ditemukan.']);
        }

        try {
            TaskV2::create([
                'project_code' => $project_code,
                'nama_kantong' => $headerTask->nama_kantong,
                'tipe_gate' => 'INFRA',
                'nama_gate' => $validated['nama_gate'],
                'nama' => 'ASPAL',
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
        $validated = $request->validate([
            'group_name' => 'required|string|max:255',
        ]);

        $isExist = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->where('nama', 'BONGKAR')
            ->where('nama_gate', $validated['group_name'])
            ->exists();

        if ($isExist) {
            return redirect()->back()->withErrors(['msg' => 'Nama group "' . $validated['group_name'] . '" sudah ada.']);
        }

        $anyInfraTask = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->first();

        try {
            TaskV2::create([
                'project_code' => $project_code,
                'nama_kantong' => 'Bongkar',
                'tipe_gate' => 'INFRA',
                'nama_gate' => $validated['group_name'],
                'nama' => 'BONGKAR',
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

            $this->createOrUseAssemblyCard(
                $project_code,
                'Pengerjaan Infra BONGKAR',
                $anyInfraTask ? $anyInfraTask->start_date : now(),
                $anyInfraTask ? $anyInfraTask->end_date : now(),
                'INFRA',
                false,
                'Infrastructure',
                'BONGKAR'
            );

            return redirect()->back()->with('success', 'Grup Bongkar Existing "' . $validated['group_name'] . '" berhasil dibuat.');
        } catch (\Exception $e) {
            Log::error('Error in storeBongkarExistingGroup: ' . $e->getMessage());
            return redirect()->back()->withErrors(['msg' => 'Gagal membuat grup. Terjadi kesalahan.']);
        }
    }

    public function storeBongkarExistingTask(Request $request, $project_code)
    {
        $validated = $request->validate([
            'nama_gate' => 'required|string|max:255',
            'task_name' => 'required|string|max:255',
        ]);

        $headerTask = TaskV2::where('project_code', $project_code)
            ->where('tipe_gate', 'INFRA')
            ->where('nama', 'BONGKAR')
            ->where('nama_gate', $validated['nama_gate'])
            ->where('task', null)
            ->first();

        if (!$headerTask) {
            return redirect()->back()->withErrors(['msg' => 'Grup ' . $validated['nama_gate'] . ' tidak ditemukan.']);
        }

        try {
            TaskV2::create([
                'project_code' => $project_code,
                'nama_kantong' => $headerTask->nama_kantong,
                'tipe_gate' => 'INFRA',
                'nama_gate' => $validated['nama_gate'],
                'nama' => 'BONGKAR',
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
        // [PERUBAHAN 1] Tambahkan PM, PK, OFFICE ke validasi
        $validated = $request->validate([
            'group_name' => 'required|string|max:255',
            'group_type' => 'required|string|in:PANEL,BACKBONE,ASPAL,BONGKAR,EXISTING,PM,PK,OFFICE',
        ]);

        try {
            $query = TaskV2::where('project_code', $project_code)
                ->where('tipe_gate', 'INFRA');

            // [PERUBAHAN 2] Logika Percabangan
            if (in_array($validated['group_type'], ['PM', 'PK', 'OFFICE'])) {
                // Untuk PM/PK/OFFICE, grup didefinisikan oleh 'nama_kantong'
                $query->where('nama', $validated['group_type'])
                    ->where('nama_kantong', $validated['group_name']);
            } elseif ($validated['group_type'] === 'EXISTING') {
                // Existing tidak punya 'nama' (null), grup di 'nama_gate'
                $query->whereNull('nama')
                    ->where('nama_gate', $validated['group_name']);
            } else {
                // Panel, Backbone, Aspal, Bongkar -> grup di 'nama_gate'
                $query->where('nama', $validated['group_type'])
                    ->where('nama_gate', $validated['group_name']);
            }

            $query->delete();

            return redirect()->back()->with('success', 'Group "' . $validated['group_name'] . '" beserta semua task-nya berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Error in destroyGroup: ' . $e->getMessage());
            return redirect()->back()->withErrors(['msg' => 'Gagal menghapus group. Terjadi kesalahan.']);
        }
    }

    public function updateGroupName(Request $request, $project_code)
    {
        // [PERUBAHAN 1] Tambahkan PM, PK, OFFICE ke validasi
        $validated = $request->validate([
            'old_group_name' => 'required|string',
            'new_group_name' => 'required|string|max:255',
            'group_type'     => 'required|string|in:PANEL,BACKBONE,ASPAL,BONGKAR,EXISTING,PM,PK,OFFICE',
        ]);

        try {
            // Setup Query Dasar
            $baseQuery = TaskV2::where('project_code', $project_code)
                ->where('tipe_gate', 'INFRA');

            // [PERUBAHAN 2] Logika Percabangan untuk Cek Duplikat & Update
            if (in_array($validated['group_type'], ['PM', 'PK', 'OFFICE'])) {
                // --- LOGIKA UNTUK PM, PK, OFFICE (Update nama_kantong) ---

                // 1. Cek apakah nama baru sudah dipakai di tipe yang sama
                $isExist = (clone $baseQuery)
                    ->where('nama', $validated['group_type'])
                    ->where('nama_kantong', $validated['new_group_name'])
                    ->exists();

                if ($isExist) {
                    return redirect()->back()->withErrors(['msg' => 'Nama kantong "' . $validated['new_group_name'] . '" sudah ada.']);
                }

                // 2. Lakukan Update
                (clone $baseQuery)
                    ->where('nama', $validated['group_type'])
                    ->where('nama_kantong', $validated['old_group_name'])
                    ->update(['nama_kantong' => $validated['new_group_name']]);
            } else {
                // --- LOGIKA UNTUK PANEL, BACKBONE, DLL (Update nama_gate) ---

                // Filter tambahan untuk tipe 'nama'
                if ($validated['group_type'] !== 'EXISTING') {
                    $baseQuery->where('nama', $validated['group_type']);
                } else {
                    $baseQuery->whereNull('nama');
                }

                // 1. Cek Duplikat
                $isExist = (clone $baseQuery)
                    ->where('nama_gate', $validated['new_group_name'])
                    ->exists();

                if ($isExist) {
                    return redirect()->back()->withErrors(['msg' => 'Nama grup "' . $validated['new_group_name'] . '" sudah ada.']);
                }

                // 2. Lakukan Update
                (clone $baseQuery)
                    ->where('nama_gate', $validated['old_group_name'])
                    ->update(['nama_gate' => $validated['new_group_name']]);
            }

            return redirect()->back()->with('success', 'Nama grup berhasil diubah menjadi "' . $validated['new_group_name'] . '".');
        } catch (\Exception $e) {
            Log::error('Error in updateGroupName: ' . $e->getMessage());
            return redirect()->back()->withErrors(['msg' => 'Gagal mengubah nama grup.']);
        }
    }
}
