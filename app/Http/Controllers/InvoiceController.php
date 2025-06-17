<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Kantong;
use App\Models\AccessKantong;
use App\Models\ItemEntry;
use App\Models\ItemExit;
use App\Models\ItemAdmin;
use App\Models\ItemRambu;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

class InvoiceController extends Controller
{
    private function getInvoiceData($project_code)
    {
        $project = Project::where('project_code', $project_code)->firstOrFail();

        return [
            'project' => $project,
            'project_name' => $project->project_name,
            'project_code' => $project->project_code,
            'kantongs' => Kantong::where('project_code', $project->project_code)->get(),
            'accessData' => AccessKantong::where('project_code', $project->project_code)->get(),
            'itemEntries' => ItemEntry::where('project_code', $project->project_code)->get(),
            'itemExits' => ItemExit::where('project_code', $project->project_code)->get(),
            'itemAdmins' => ItemAdmin::where('project_code', $project->project_code)->get(),
            'itemRambus' => ItemRambu::where('project_code', $project->project_code)->get(),
        ];
    }


    public function show($project_code)
    {
        try {
            $data = $this->getInvoiceData($project_code);
            return view('invoice', $data);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Invoice not found for project_code: ' . $project_code);
            return redirect()->route('projects')->with('error', 'Invoice untuk proyek yang diminta tidak ditemukan.');
        } catch (\Exception $e) {
            Log::error('Error in InvoiceController@show: ' . $e->getMessage());
            return redirect()->route('projects')
                ->with('error', 'Terjadi kesalahan saat memuat data invoice.');
        }
    }


    public function generatePDF($project_code)
    {
        try {
            $data = $this->getInvoiceData($project_code);
            $pdf = Pdf::loadView('invoice', $data);

            return $pdf->download('invoice-' . $project_code . '.pdf');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('PDF generation failed. Invoice not found for project_code: ' . $project_code);
            return redirect()->back()->with('error', 'Gagal membuat PDF. Invoice tidak ditemukan.');
        } catch (\Exception $e) {
            Log::error('Error generating PDF: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Gagal membuat PDF. Terjadi kesalahan internal.');
        }
    }
}
