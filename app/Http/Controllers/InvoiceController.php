<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Kantong;
use App\Models\AccessKantong;
use App\Models\ItemEntry;
use App\Models\ItemExit;
use App\Models\ItemAdmin;
use App\Models\ItemAsset;
use Spatie\Browsershot\Browsershot;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InvoiceController extends Controller
{
    /**
     * Mengambil data invoice.
     */
    private function getInvoiceData($project_code, $type, $submission_version = null)
    {
        $project = Project::where('project_code', $project_code)->firstOrFail();

        // Filter data berdasarkan Tipe (IR/POR)
        $entryQuery = ItemEntry::where('project_code', $project_code)
            ->whereIn('jenis_permintaan', ['IR', 'POR'])
            ->where('jenis_permintaan', $type);

        $exitQuery = ItemExit::where('project_code', $project_code)
            ->whereIn('jenis_permintaan', ['IR', 'POR'])
            ->where('jenis_permintaan', $type);

        $adminQuery = ItemAdmin::where('project_code', $project_code);
        if (in_array('jenis_permintaan', (new ItemAdmin)->getFillable())) {
            $adminQuery->whereIn('jenis_permintaan', ['IR', 'POR'])
                ->where('jenis_permintaan', $type);
        } elseif ($type === 'POR') {
            $adminQuery->whereRaw('1 = 0'); // POR tidak ada admin items
        }

        $assetQuery = ItemAsset::where('project_code', $project_code)
            ->whereIn('jenis_permintaan', ['IR', 'POR'])
            ->where('jenis_permintaan', $type);

        // Filter Versi jika ada
        if ($submission_version !== null) {
            $entryQuery->where('submission_version', $submission_version);
            $exitQuery->where('submission_version', $submission_version);
            $adminQuery->where('submission_version', $submission_version);
            $assetQuery->where('submission_version', $submission_version);
        }

        $itemEntries = $entryQuery->get();
        $itemExits = $exitQuery->get();
        $itemAdmins = $adminQuery->get();
        $itemAssets = $assetQuery->get();

        // Cari nomor dokumen
        $allItems = $itemEntries->concat($itemExits)->concat($itemAdmins)->concat($itemAssets);
        $current_ir = $allItems->firstWhere('nomor_ir', '!=', null)?->nomor_ir;
        $current_por = $allItems->firstWhere('nomor_por', '!=', null)?->nomor_por;

        return [
            'project' => $project,
            'project_name' => $project->project_name,
            'project_code' => $project->project_code,
            'kantongs' => Kantong::where('project_code', $project->project_code)->get(),
            'accessData' => AccessKantong::where('project_code', $project->project_code)->get(),
            'itemEntries' => $itemEntries,
            'itemExits' => $itemExits,
            'itemAdmins' => $itemAdmins,
            'itemAssets' => $itemAssets,
            'nomor_ir_found' => $current_ir,
            'nomor_por_found' => $current_por,
        ];
    }

    public function show(Request $request, $project_code, $submission_version = null)
    {
        try {
            $type = $request->query('type', 'IR');
            $data = $this->getInvoiceData($project_code, $type, $submission_version);

            $data['type'] = $type;
            $data['submission_version'] = $submission_version;
            $data['itemAssets'] = collect($data['itemAssets'])->groupBy('nama_kantong');
            $data['custom_data'] = null;

            return view('invoice', $data);
        } catch (\Exception $e) {
            Log::error('Error Show Invoice: ' . $e->getMessage());
            return redirect()->route('home')->with('error', 'Gagal memuat invoice.');
        }
    }

    // [FIX PENTING] Tambahkan kembali $type di parameter agar URL terbaca
    public function generatePDF(Request $request, $project_code, $type, $submission_version = null)
    {
        try {
            // 1. Ambil Data (Parameter $type menjamin data IR/POR benar)
            $data = $this->getInvoiceData($project_code, $type, $submission_version);

            $data['type'] = $type;
            $data['submission_version'] = $submission_version;
            $data['itemAssets'] = collect($data['itemAssets'])->groupBy('nama_kantong');

            // 2. Tangkap Tanda Tangan (Custom Data)
            $customDataJson = $request->query('custom_data');
            $data['custom_data'] = $customDataJson ? json_decode(urldecode($customDataJson), true) : null;

            // 3. Nama File
            $project = $data['project'];
            $legal_short = match ($project->legal) {
                'PT. Centrepark Citra Corpora' => 'CP',
                'Inovasi Parkir Mandiri' => 'IPM',
                'Parkirindo Solusi Gemilang' => 'PARKIRINDO',
                default => 'LEGAL'
            };

            // Logic Tanggal & Nomor Dokumen
            $submission_date = $project->created_at;
            if (($submission_version ?? 1) > 1) {
                $firstItem = $data['itemEntries']->concat($data['itemExits'])->concat($data['itemAdmins'])->concat($data['itemAssets']->flatten())->first();
                if ($firstItem) $submission_date = $firstItem->created_at;
            }

            $dateStr = $submission_date instanceof Carbon ? $submission_date->format('Y.m.d') : Carbon::parse($submission_date)->format('Y.m.d');
            $defaultDoc = 'IT.' . $dateStr . '.' . $project->id_por_ir;
            $docNum = ($type == 'IR' ? $data['nomor_ir_found'] : $data['nomor_por_found']) ?? $defaultDoc;

            $filename = sprintf('IT-%s-%s-%s-%s-%s.pdf', $legal_short, $docNum, $project->project_code, $project->project_name, ($type == 'IR' ? 'Logistik' : 'ISMA'));
            $filename = preg_replace('/[^A-Za-z0-9\-\.]/', '_', $filename);

            // 4. Generate PDF dengan Browsershot (Support CSS Grid/Flexbox)
            $html = view('invoice', $data)->render();

            $pdfContent = Browsershot::html($html)
                ->setNodeBinary('/usr/local/bin/node')
                ->setNpmBinary('/usr/local/bin/npm')
                ->setChromePath('/var/www/html/Dashboard-Project-Management/storage/bin/chrome-headless-shell/linux-142.0.7444.175/chrome-headless-shell-linux64/chrome-headless-shell')
                ->format('A4')
                ->landscape()
                ->margins(5, 5, 5, 5)
                ->showBackground()
                ->noSandbox()
                ->dismissDialogs() // Penting: Abaikan alert/confirm saat print
                ->setOption('args', ['--disable-web-security'])
                ->pdf();

            return response($pdfContent)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
        } catch (\Exception $e) {
            Log::error('Error PDF: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal download PDF: ' . $e->getMessage());
        }
    }

    public function updateItems(Request $request, $project_code)
    {
        $items = $request->json()->all();
        if (empty($items)) return response()->json(['success' => false], 400);

        DB::beginTransaction();
        try {
            foreach ($items as $item) {
                if (empty($item['nama_item'])) continue;
                $upd = ['specification' => $item['specification'] ?? null, 'notes' => $item['notes'] ?? null];

                ItemEntry::where('project_code', $project_code)->where('nama_item', $item['nama_item'])->update($upd);
                ItemExit::where('project_code', $project_code)->where('nama_item', $item['nama_item'])->update($upd);
                ItemAdmin::where('project_code', $project_code)->where('nama_item', $item['nama_item'])->update($upd);
                ItemAsset::where('project_code', $project_code)->where('nama_item', $item['nama_item'])->update($upd);
            }
            DB::commit();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
