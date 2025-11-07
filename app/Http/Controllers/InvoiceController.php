<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Kantong;
use App\Models\AccessKantong;
use App\Models\ItemEntry;
use App\Models\ItemExit;
use App\Models\ItemAdmin;
use App\Models\ItemAsset;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // [BARU] Import DB facade untuk transaction

class InvoiceController extends Controller
{
    /**
     * Mengambil data yang diperlukan untuk invoice berdasarkan project_code dan tipe (IR/POR).
     *
     * @param string $project_code
     * @param string $type
     * @param int|null $submission_version
     * @return array
     */
    private function getInvoiceData($project_code, $type, $submission_version = null)
    {
        $project = Project::where('project_code', $project_code)->firstOrFail();

        // [MODIFIKASI] Buat query dasar untuk setiap model
        // [LOGIC TAMBAHAN] Pastikan HANYA 'IR' atau 'POR' yang ditarik untuk invoice, 'PARKEE' tidak.
        $entryQuery = ItemEntry::where('project_code', $project_code)
            ->whereIn('jenis_permintaan', ['IR', 'POR']) // <-- TAMBAHAN: Hanya IR/POR
            ->where('jenis_permintaan', $type);

        $exitQuery = ItemExit::where('project_code', $project_code)
            ->whereIn('jenis_permintaan', ['IR', 'POR']) // <-- TAMBAHAN: Hanya IR/POR
            ->where('jenis_permintaan', $type);

        // [MODIFIKASI] Cek jika ItemAdmin punya 'jenis_permintaan'
        $adminQuery = ItemAdmin::where('project_code', $project_code);
        if (in_array('jenis_permintaan', (new ItemAdmin)->getFillable())) {
            $adminQuery->whereIn('jenis_permintaan', ['IR', 'POR']) // <-- TAMBAHAN: Hanya IR/POR
                ->where('jenis_permintaan', $type);
        } elseif ($type === 'POR') {
            // Jika tidak ada kolom 'jenis_permintaan' dan tipe POR, jangan tampilkan item admin
            $adminQuery->whereRaw('1 = 0');
        }
        // Jika tidak ada kolom 'jenis_permintaan' dan tipe IR, $adminQuery tetap mengambil semua (default)

        $assetQuery = ItemAsset::where('project_code', $project_code)
            ->whereIn('jenis_permintaan', ['IR', 'POR']) // <-- TAMBAHAN: Hanya IR/POR
            ->where('jenis_permintaan', $type);

        // [MODIFIKASI] Terapkan filter versi jika disediakan
        if ($submission_version !== null) {
            $entryQuery->where('submission_version', $submission_version);
            $exitQuery->where('submission_version', $submission_version);
            $adminQuery->where('submission_version', $submission_version);
            $assetQuery->where('submission_version', $submission_version);
        }

        // [MODIFIKASI] Ambil semua data collection
        $itemEntries = $entryQuery->get();
        $itemExits = $exitQuery->get();
        $itemAdmins = $adminQuery->get();
        $itemAssets = $assetQuery->get();

        // [MODIFIKASI] Cari nomor IR/POR yang sudah tersimpan, seperti di edititem.blade.php
        $allItemsForSearch = $itemEntries->concat($itemExits)->concat($itemAdmins)->concat($itemAssets);

        // Cari nomor IR yang sudah ada
        $current_ir = $allItemsForSearch->firstWhere('nomor_ir', '!=', null)?->nomor_ir;

        // Cari nomor POR yang sudah ada
        $current_por = $allItemsForSearch->firstWhere('nomor_por', '!=', null)?->nomor_por;
        // [AKHIR MODIFIKASI]

        return [
            'project' => $project,
            'project_name' => $project->project_name,
            'project_code' => $project->project_code,
            'kantongs' => Kantong::where('project_code', $project->project_code)->get(),
            'accessData' => AccessKantong::where('project_code', $project->project_code)->get(),
            // [MODIFIKASI] Kirim collection yang sudah di-fetch
            'itemEntries' => $itemEntries,
            'itemExits' => $itemExits,
            'itemAdmins' => $itemAdmins,
            'itemAssets' => $itemAssets, // Kirim sebagai collection
            'nomor_ir_found' => $current_ir, // [MODIFIKASI] Kirim nomor IR
            'nomor_por_found' => $current_por, // [MODIFIKASI] Kirim nomor POR
        ];
    }

    /**
     * [FIXED] Method ini HANYA untuk MENAMPILKAN halaman invoice di browser.
     * Seharusnya tidak mengunduh file apa pun.
     *
     * @param Request $request
     * @param string $project_code
     * @param int|null $submission_version
     * @return \Illuminate\View\View
     */
    public function show(Request $request, $project_code, $submission_version = null)
    {
        try {
            // Ambil 'type' dari parameter query URL, default ke 'IR' jika tidak ada.
            $type = $request->query('type', 'IR');

            // [MODIFIKASI] Kirim submission_version ke getInvoiceData
            $data = $this->getInvoiceData($project_code, $type, $submission_version);
            $data['type'] = $type; // Kirim variabel $type ke view
            $data['submission_version'] = $submission_version; // Kirim versi ke view

            // [MODIFIKASI] Ubah itemAssets menjadi Collection (jika belum) dan groupBy
            $data['itemAssets'] = collect($data['itemAssets'])->groupBy('nama_kantong');


            // Mengembalikan view 'invoice' dengan data yang relevan.
            // Ini akan merender halaman HTML di browser.
            return view('invoice', $data);
        } catch (\Exception $e) {
            Log::error('Error in InvoiceController@show: ' . $e->getMessage());
            return redirect()->route('home')->with('error', 'Terjadi kesalahan saat memuat data invoice.');
        }
    }

    /**
     * Method ini HANYA untuk MENGUNDUH invoice dalam format PDF.
     *
     * @param string $project_code
     * @param string $type
     * @param int|null $submission_version
     * @return \Illuminate\Http\Response
     */

    public function generatePDF($project_code, $type, $submission_version = null)
    {
        try {
            // [MODIFIKASI] Kirim submission_version ke getInvoiceData
            $data = $this->getInvoiceData($project_code, $type, $submission_version);
            $data['type'] = $type; // Kirim variabel $type ke view
            $data['submission_version'] = $submission_version; // Kirim versi ke view

            // [MODIFIKASI] Ubah itemAssets menjadi Collection (jika belum) dan groupBy
            $data['itemAssets'] = collect($data['itemAssets'])->groupBy('nama_kantong');

            $pdf = Pdf::loadView('invoice', $data);

            // [MODIFIKASI] Tambahkan versi ke nama file jika ada
            $versionString = $submission_version ? '-v' . $submission_version : '';
            $filename = 'invoice-' . strtolower($type) . '-' . $project_code . $versionString . '.pdf';

            // Menggunakan ->download() untuk memaksa browser mengunduh file PDF.
            return $pdf->download($filename);
        } catch (\Exception $e) {
            Log::error('Error generating PDF: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal membuat PDF.');
        }
    }

    /**
     * [BARU] Method untuk update specification dan notes dari invoice.
     *
     * @param Request $request
     * @param string $project_code
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateItems(Request $request, $project_code)
    {
        $itemsToUpdate = $request->json()->all();

        if (empty($itemsToUpdate)) {
            return response()->json(['success' => false, 'message' => 'Tidak ada data untuk disimpan.'], 400);
        }

        // Validasi sederhana
        $project = Project::where('project_code', $project_code)->first();
        if (!$project) {
            return response()->json(['success' => false, 'message' => 'Project tidak ditemukan.'], 404);
        }

        DB::beginTransaction();
        try {
            foreach ($itemsToUpdate as $item) {
                $nama_item = $item['nama_item'] ?? null;
                if (!$nama_item) continue;

                $updateData = [
                    'specification' => $item['specification'] ?? null,
                    'notes' => $item['notes'] ?? null,
                ];

                // Update serentak di semua tabel item
                ItemEntry::where('project_code', $project_code)
                    ->where('nama_item', $nama_item)
                    ->update($updateData);

                ItemExit::where('project_code', $project_code)
                    ->where('nama_item', $nama_item)
                    ->update($updateData);

                ItemAdmin::where('project_code', $project_code)
                    ->where('nama_item', $nama_item)
                    ->update($updateData);

                ItemAsset::where('project_code', $project_code)
                    ->where('nama_item', $nama_item)
                    ->update($updateData);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Perubahan berhasil disimpan.']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Gagal update item invoice: {$e->getMessage()}");
            return response()->json(['success' => false, 'message' => 'Terjadi error di server.'], 500);
        }
    }
}
