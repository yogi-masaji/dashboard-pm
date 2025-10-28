<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\HomHistory; // Model baru untuk history
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class HomController extends Controller
{
    /**
     * Menampilkan halaman history HOM untuk project tertentu.
     * (Anda perlu membuat view untuk ini, misal: 'projects.hom_history')
     *
     * @param string $project_code
     * @return \Illuminate\View\View
     */
    public function index($project_code)
    {
        $project = Project::where('project_code', $project_code)->firstOrFail();

        // Ambil semua history HOM untuk project ini, diurutkan dari yang terbaru
        $homHistory = HomHistory::where('project_code', $project_code)
            ->with('uploader') // Asumsi ada relasi 'uploader' di model HomHistory
            ->orderBy('created_at', 'desc')
            ->get();

        // Anda perlu membuat view 'projects.hom_history'
        // return view('projects.hom_history', compact('project', 'homHistory'));

        // Untuk saat ini, kita kembalikan JSON agar bisa di-tes
        return response()->json([
            'project' => $project,
            'history' => $homHistory
        ]);
    }

    /**
     * Menyimpan file HOM PDF yang baru diupload.
     *
     * @param \Illuminate\Http\Request $request
     * @param string $project_code
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request, $project_code)
    {
        $validator = Validator::make($request->all(), [
            'hom_pdf' => 'required|file|mimes:pdf|max:20480', // Maks 20MB
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $project = Project::where('project_code', $project_code)->firstOrFail();

        if ($request->hasFile('hom_pdf')) {
            $file = $request->file('hom_pdf');

            // 1. Tentukan nama file asli sesuai permintaan
            // Mengganti spasi dengan underscore agar aman untuk nama file
            $originalName = 'Hom_' . Str::slug($project->project_name, '_') . '.pdf';

            // 2. Buat nama file yang unik untuk disimpan di storage (agar history tidak tertimpa)
            $timestamp = now()->format('Ymd_His');
            $storedFileName = 'Hom_' . $project_code . '_' . $timestamp . '.pdf';

            // 3. Simpan file ke storage/app/public/hom_files
            $path = $file->storeAs('hom_files', $storedFileName, 'public');

            // 4. Catat ke database history
            HomHistory::create([
                'project_code'  => $project_code,
                'file_name'     => $storedFileName,
                'original_name' => $originalName,
                'file_path'     => $path,
                'uploaded_by'   => Auth::id(), // Simpan ID user yang upload
                'created_at'    => now(), // Tanggal upload
            ]);

            return redirect()->back()->with('success', 'File HOM PDF berhasil diupload.');
        }

        return redirect()->back()->withErrors(['msg' => 'Gagal mengupload file.']);
    }

    /**
     * Menampilkan file PDF dari history berdasarkan ID.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $homHistory = HomHistory::findOrFail($id);

        // Otorisasi: Anda mungkin ingin mengecek apakah user boleh melihat file ini
        // ... (logika otorisasi) ...

        // Cek apakah file ada
        if (!Storage::disk('public')->exists($homHistory->file_path)) {
            abort(404, 'File not found.');
        }

        // Tampilkan file di browser (inline)
        return Storage::disk('public')->response($homHistory->file_path);
    }
}
