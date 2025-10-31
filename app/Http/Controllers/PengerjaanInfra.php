<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Kantong;
use App\Models\AccessKantong;
use App\Models\TaskV2;
use App\Models\CustomTask;
use App\Models\ItemEntry;
use App\Models\ItemExit;
use App\Models\ItemAdmin;
use App\Models\ItemAsset;
use App\Models\HomHistory;
use Illuminate\Http\Request;

class PengerjaanInfra extends Controller
{

    public function showCurrentProject($project_name)
    {
        $project = Project::where('project_name', $project_name)->firstOrFail();

        $kantongs = Kantong::where('project_code', $project->project_code)->get();
        $accessData = AccessKantong::where('project_code', $project->project_code)->get();
        $task_v2 = TaskV2::where('project_code', $project->project_code)->get();
        $customTasks = CustomTask::where('project_code', $project->project_code)->get();

        // =================================================================
        // START: Logic for grouping checklist items
        // =================================================================
        $itemEntries = ItemEntry::where('project_code', $project->project_code)->get();
        $itemExits = ItemExit::where('project_code', $project->project_code)->get();
        $itemAdmins = ItemAdmin::where('project_code', $project->project_code)->get();
        $itemAssets = ItemAsset::where('project_code', $project->project_code)->get(); // [BARU] Ambil Item Asset

        // Combine all items into one collection, adding a 'type' identifier
        $allItems = collect([]);
        foreach ($itemEntries as $item) {
            $item->type = 'entry';
            $item->original_id = $item->id_entry;
            $allItems->push($item);
        }
        foreach ($itemExits as $item) {
            $item->type = 'exit';
            $item->original_id = $item->id_exit;
            $allItems->push($item);
        }
        foreach ($itemAdmins as $item) {
            $item->type = 'admin';
            $item->original_id = $item->id_admin;
            $allItems->push($item);
        }
        // [BARU] Tambahkan item asset ke allItems
        foreach ($itemAssets as $item) {
            $item->type = 'asset';
            $item->original_id = $item->id_asset;
            $allItems->push($item);
        }

        // Group by item name and process
        $groupedItems = $allItems->groupBy('nama_item')->map(function ($items, $nama_item) {
            // Sum quantities
            $totalQuantity = $items->sum('quantity');

            // If any item is 'Tidak Sesuai', the group status is 'Tidak Sesuai'.
            // Otherwise, if all are 'Sesuai', the status is 'Sesuai'.
            // Otherwise, it's considered 'Tidak Sesuai' (e.g., if some are null/pending).
            $isNotSesuai = $items->contains('status', 'Tidak Sesuai');
            $allSesuai = $items->every(function ($item) {
                return $item->status === 'Sesuai';
            });

            $status = 'Tidak Sesuai'; // Default status
            if (!$isNotSesuai && $allSesuai) {
                $status = 'Sesuai';
            }

            // Collect all original IDs and types for the update action
            $original_items = $items->map(function ($item) {
                return ['type' => $item->type, 'id' => $item->original_id];
            })->toArray();

            // Find the first available proof photo
            $bukti_foto = $items->firstWhere('bukti_foto', '!=', null)['bukti_foto'] ?? null;

            return (object) [
                'nama_item' => $nama_item,
                'quantity' => $totalQuantity,
                'status' => $status,
                'bukti_foto' => $bukti_foto,
                'original_items' => json_encode($original_items), // Pass as JSON string
            ];
        })->values(); // Use values() to reset keys to 0, 1, 2...

        $totalItemCount = $groupedItems->count();
        $totalItemSesuaiCount = $groupedItems->where('status', 'Sesuai')->count();
        // =================================================================
        // END: Logic for grouping checklist items
        // =================================================================


        // Hitung progres berdasarkan TaskV2
        $countTasksProject = $task_v2->count();
        $finishedStatuses = ['Aktif', 'Terpasang', 'Tidak Pakai'];
        $countFinishedTasksProject = $task_v2->whereIn('status', $finishedStatuses)->count();

        $totalprogress = 0;
        $progressDisplay = '0,00';

        if ($countTasksProject > 0) { // Hindari pembagian dengan nol
            $totalprogress = ($countFinishedTasksProject / $countTasksProject) * 100;
            $progressDisplay = number_format($totalprogress, 2, ',', '.');
        }
        $latestHom = HomHistory::where('project_code', $project->project_code)
            ->orderBy('created_at', 'desc')
            ->first();

        $latestHomName = $latestHom ? $latestHom->original_name : 'Belum ada file HOM';

        return view('pengerjaaninfra', [
            'project_name' => $project->project_name,
            'project_code' => $project->project_code,
            'perusahaan' => $project->perusahaan,
            'legal' => $project->legal,
            'pic' => $project->pic,
            'pic_ops' => $project->pic_ops,
            'pic_it' => $project->pic_it,
            'bidang_usaha' => $project->bidang_usaha,
            'alamat' => $project->alamat,
            'target_live_project' => $project->target_live_project,
            'sistem_operasional' => $project->sistem_operasional,
            'cashflow' => $project->cashflow,
            'notes' => $project->notes,
            'technology' => $project->technology,
            'jenis_kerjasama' => $project->jenis_kerjasama,
            'status_asset' => $project->status_asset,
            'project_category' => $project->project_category,
            'model_parkir' => $project->model_parkir,
            'kantongs' => $kantongs,
            'accessData' => $accessData,

            // Pass the new grouped items and remove the old ones
            'groupedItems' => $groupedItems,
            'itemEntries' => collect(), // Pass empty collections to avoid errors
            'itemExits' => collect(),
            'itemAdmins' => collect(),
            'itemAssets' => collect(), // [BARU] Pass empty collection

            'task_v2' => $task_v2,
            'customTasks' => $customTasks,
            'task' => collect(),
            'countTasksProject' => $countTasksProject,
            'countFinishedTasksProject' => $countFinishedTasksProject,
            'totalprogress' => $totalprogress,
            'progressDisplay' => $progressDisplay,
            'totalItemCount' => $totalItemCount,
            'totalItemSesuaiCount' => $totalItemSesuaiCount,
            'latestHomName' => $latestHomName,
        ]);
    }
}
