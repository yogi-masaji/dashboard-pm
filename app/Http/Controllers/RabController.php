<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\RabHistory; // [DIUBAH] Menggunakan model RabHistory
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class RabController extends Controller
{
    /**
     * Menampilkan history RAB untuk project tertentu (via JSON).
     *
     * @param string $project_code
     * @return \Illuminate\Http\JsonResponse
     */
    public function index($project_code)
    {
        $project = Project::where('project_code', $project_code)->firstOrFail();

        // [DIUBAH] Ambil history RAB
        $rabHistory = RabHistory::where('project_code', $project_code)
            ->with('uploader')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'project' => $project,
            'history' => $rabHistory // [DIUBAH] Variabel history
        ]);
    }

    /**
     * Menyimpan file RAB PDF yang baru diupload.
     *
     * @param \Illuminate\Http\Request $request
     * @param string $project_code
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request, $project_code)
    {
        $validator = Validator::make($request->all(), [
            'rab_pdf' => 'required|file|mimes:pdf|max:20480', // [DIUBAH] Validasi input 'rab_pdf'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $project = Project::where('project_code', $project_code)->firstOrFail();

        if ($request->hasFile('rab_pdf')) { // [DIUBAH] Cek file 'rab_pdf'
            $file = $request->file('rab_pdf'); // [DIUBAH] Ambil file 'rab_pdf'

            // 1. [DIUBAH] Tentukan nama file asli untuk RAB
            $originalName = 'Rab_' . Str::slug($project->project_name, '_') . '.pdf';

            // 2. [DIUBAH] Buat nama file unik untuk disimpan
            $timestamp = now()->format('Ymd_His');
            $storedFileName = 'Rab_' . $project_code . '_' . $timestamp . '.pdf';

            // 3. [DIUBAH] Simpan file ke storage/app/public/rab_files
            $path = $file->storeAs('rab_files', $storedFileName, 'public');

            // 4. [DIUBAH] Catat ke database history RAB
            RabHistory::create([
                'project_code'  => $project_code,
                'file_name'     => $storedFileName,
                'original_name' => $originalName,
                'file_path'     => $path,
                'uploaded_by'   => Auth::id(),
                'created_at'    => now(),
            ]);

            return redirect()->back()->with('success', 'File RAB PDF berhasil diupload.');
        }

        return redirect()->back()->withErrors(['msg' => 'Gagal mengupload file.']);
    }

    /**
     * Menampilkan file PDF dari history RAB berdasarkan ID.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $rabHistory = RabHistory::findOrFail($id); // [DIUBAH] Cari di RabHistory

        // Cek apakah file ada
        if (!Storage::disk('public')->exists($rabHistory->file_path)) {
            abort(404, 'File not found.');
        }

        // Tampilkan file di browser (inline)
        return Storage::disk('public')->response($rabHistory->file_path);
    }
}
