<?php

namespace App\Http\Controllers;

use App\Models\CustomTask;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomTaskController extends Controller
{
    /**
     * Store a newly created custom task in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $project_code
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request, $project_code)
    {
        // [FIX] Mengambil data secara eksplisit dari JSON payload
        $payload = $request->json()->all();

        $validator = Validator::make($payload, [
            'title' => 'required|string|max:255',
            'headers' => 'required|array',
            'data' => 'sometimes|array', // 'sometimes' agar data boleh kosong
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Menggunakan data dari payload yang sudah divalidasi
        $customTask = CustomTask::create([
            'project_code' => $project_code,
            'title' => $payload['title'],
            'headers' => $payload['headers'],
            'data' => $payload['data'] ?? [], // Default ke array kosong jika tidak ada
        ]);

        return response()->json([
            'message' => 'Custom task created successfully!',
            'task' => $customTask
        ], 201);
    }

    /**
     * Update the specified custom task in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CustomTask  $customTask
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, CustomTask $customTask)
    {
        // [FIX] Mengambil data secara eksplisit dari JSON payload
        $payload = $request->json()->all();

        $validator = Validator::make($payload, [
            'title' => 'required|string|max:255',
            'headers' => 'required|array',
            'data' => 'sometimes|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Menggunakan data dari payload yang sudah divalidasi
        $customTask->update([
            'title' => $payload['title'],
            'headers' => $payload['headers'],
            'data' => $payload['data'] ?? [],
        ]);

        return response()->json([
            'message' => 'Custom task updated successfully!',
            'task' => $customTask
        ]);
    }

    /**
     * Remove the specified custom task from storage.
     *
     * @param  \App\Models\CustomTask  $customTask
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(CustomTask $customTask)
    {
        $customTask->delete();

        return response()->json(['message' => 'Custom task deleted successfully!']);
    }
}
