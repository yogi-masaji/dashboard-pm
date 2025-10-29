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
     * @return array
     */
    private function getInvoiceData($project_code, $type)
    {
        $project = Project::where('project_code', $project_code)->firstOrFail();

        return [
            'project' => $project,
            'project_name' => $project->project_name,
            'project_code' => $project->project_code,
            'kantongs' => Kantong::where('project_code', $project->project_code)->get(),
            'accessData' => AccessKantong::where('project_code', $project->project_code)->get(),
            // Filter item berdasarkan jenis permintaan (type)
            'itemEntries' => ItemEntry::where('project_code', $project_code)->where('jenis_permintaan', $type)->get(),
            'itemExits' => ItemExit::where('project_code', $project_code)->where('jenis_permintaan', $type)->get(),
            'itemAdmins' => ItemAdmin::where('project_code', $project_code)->where('jenis_permintaan', $type)->get(),
            'itemAssets' => ItemAsset::where('project_code', $project_code)->where('jenis_permintaan', $type)->get(),
            // 'itemRambus' => ItemRambu::where('project_code', $project_code)->where('jenis_permintaan', 'like', $type)->get(), // Dihapus
        ];
    }

    /**
     * [FIXED] Method ini HANYA untuk MENAMPILKAN halaman invoice di browser.
     * Seharusnya tidak mengunduh file apa pun.
     *
     * @param Request $request
     * @param string $project_code
     * @return \Illuminate\View\View
     */
    public function show(Request $request, $project_code)
    {
        try {
            // Ambil 'type' dari parameter query URL, default ke 'IR' jika tidak ada.
            $type = $request->query('type', 'IR');

            $data = $this->getInvoiceData($project_code, $type);
            $data['type'] = $type; // Kirim variabel $type ke view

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
     * @return \Illuminate\Http\Response
     */
    public function generatePDF($project_code, $type)
    {
        try {
            $data = $this->getInvoiceData($project_code, $type);
            $data['type'] = $type; // Kirim variabel $type ke view

            $pdf = Pdf::loadView('invoice', $data);
            $filename = 'invoice-' . strtolower($type) . '-' . $project_code . '.pdf';

            // Menggunakan ->download() untuk memaksa browser mengunduh file PDF.
            return $pdf->download($filename);
        } catch (\Exception $e) {
            Log::error('Error generating PDF: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal membuat PDF.');
        }
    }
}
