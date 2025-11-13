<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\TaskV2; // Menggunakan model TaskV2 berdasarkan file Anda
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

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
            // 2. Cari atau buat project berdasarkan kode_lokasi
            $project = Project::firstOrCreate(
                ['project_code' => $validated['kode_lokasi']],
                [
                    'project_name' => $validated['nama_lokasi'],
                    // 'model_parkir' => 'Semi Manless',
                    'project_type' => $validated['project_type'],
                    'status' => 'New Project'
                ]
            );

            // 3. Buat task baru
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
                ]
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();


            Log::error('Error in createOrUseProjectAndTask: ' . $e->getMessage());


            if (str_contains($e->getMessage(), 'Duplicate entry')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nama lokasi sudah digunakan, silakan gunakan nama lain.',
                ], 409);
            }


            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses permintaan.',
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
}
