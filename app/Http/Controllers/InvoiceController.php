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
        $entryQuery = ItemEntry::where('project_code', $project_code)->where('jenis_permintaan', $type);
        $exitQuery = ItemExit::where('project_code', $project_code)->where('jenis_permintaan', $type);
        $adminQuery = ItemAdmin::where('project_code', $project_code)->where('jenis_permintaan', $type);
        $assetQuery = ItemAsset::where('project_code', $project_code)->where('jenis_permintaan', $type);

        // [MODIFIKASI] Terapkan filter versi jika disediakan
        if ($submission_version !== null) {
            $entryQuery->where('submission_version', $submission_version);
            $exitQuery->where('submission_version', $submission_version);
            $adminQuery->where('submission_version', $submission_version);
            $assetQuery->where('submission_version', $submission_version);
        }

        return [
            'project' => $project,
            'project_name' => $project->project_name,
            'project_code' => $project->project_code,
            'kantongs' => Kantong::where('project_code', $project->project_code)->get(),
            'accessData' => AccessKantong::where('project_code', $project->project_code)->get(),
            // [MODIFIKASI] Jalankan query yang sudah difilter
            'itemEntries' => $entryQuery->get(),
            'itemExits' => $exitQuery->get(),
            'itemAdmins' => $adminQuery->get(),
            'itemAssets' => $assetQuery->get(),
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
}
