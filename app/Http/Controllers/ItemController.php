<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\ItemEntry;
use App\Models\ItemExit;
use App\Models\ItemAdmin;
use App\Models\ItemRambu;
use App\Models\Project;
use App\Models\Kantong;
use App\Models\AccessKantong;
use App\Models\Task;
use Barryvdh\DomPDF\PDF;

class ItemController extends Controller
{

    public function create($projectCode)
    {
        // No longer need to fallback to session
        $project = Project::where('project_code', $projectCode)->firstOrFail();
        $kantongList = Kantong::where('project_code', $projectCode)->get();
        $accessData = AccessKantong::where('project_code', $projectCode)->get()->groupBy('nama_kantong');

        return view('additem', compact('project', 'kantongList', 'accessData'));
    }

    public function store(Request $request, $projectCode)
    {
        // Verify project
        $project = Project::where('project_code', $projectCode)->firstOrFail();

        $kantongList = $request->input('nama_kantong', []);

        foreach ($kantongList as $index => $namaKantong) {
            // ---- Process Item Entry ----
            $namaItemEntryList = $request->input("nama_item_entry.{$index}", []);
            $quantityEntryList = $request->input("quantity_entry.{$index}", []);
            $jenisPermintaanEntryList = $request->input("jenis_permintaan_entry.{$index}", []);

            foreach ($namaItemEntryList as $entryIndex => $namaItemEntry) {
                $quantityEntry = $quantityEntryList[$entryIndex] ?? 0;
                $jenisPermintaan = $jenisPermintaanEntryList[$entryIndex] ?? 'IR';

                if (!empty($namaItemEntry) && $quantityEntry > 0) {
                    ItemEntry::create([
                        'project_code' => $projectCode,
                        'nama_kantong' => $namaKantong,
                        'nama_item' => $namaItemEntry,
                        'quantity' => $quantityEntry,
                        'jenis_permintaan' => $jenisPermintaan,
                    ]);
                }
            }

            // ---- Process Item Exit ----
            $namaItemExitList = $request->input("nama_item_exit.{$index}", []);
            $quantityExitList = $request->input("quantity_exit.{$index}", []);
            $jenisPermintaanExitList = $request->input("jenis_permintaan_exit.{$index}", []);

            foreach ($namaItemExitList as $exitIndex => $namaItemExit) {
                $quantityExit = $quantityExitList[$exitIndex] ?? 0;
                $jenisPermintaan = $jenisPermintaanExitList[$exitIndex] ?? 'IR';

                if (!empty($namaItemExit) && $quantityExit > 0) {
                    ItemExit::create([
                        'project_code' => $projectCode,
                        'nama_kantong' => $namaKantong,
                        'nama_item' => $namaItemExit,
                        'quantity' => $quantityExit,
                        'jenis_permintaan' => $jenisPermintaan,
                    ]);
                }
            }

            // ---- Process Item Admin ----
            $namaItemAdminList = $request->input("nama_item_admin.{$index}", []);
            $quantityAdminList = $request->input("quantity_admin.{$index}", []);
            $jenisPermintaanAdminList = $request->input("jenis_permintaan_admin.{$index}", []);

            foreach ($namaItemAdminList as $adminIndex => $namaItemAdmin) {
                $quantityAdmin = $quantityAdminList[$adminIndex] ?? 0;
                $jenisPermintaan = $jenisPermintaanAdminList[$adminIndex] ?? 'IR';

                if (!empty($namaItemAdmin) && $quantityAdmin > 0) {
                    ItemAdmin::create([
                        'project_code' => $projectCode,
                        'nama_kantong' => $namaKantong,
                        'nama_item' => $namaItemAdmin,
                        'quantity' => $quantityAdmin,
                        'jenis_permintaan' => $jenisPermintaan,
                    ]);
                }
            }
        }

        // ---- Process Item Rambu ----
        $namaItemRambuList = $request->input("nama_item_rambu", []);
        $quantityRambuList = $request->input("quantity_rambu", []);
        $jenisPermintaanRambuList = $request->input("jenis_permintaan_rambu", []);

        foreach ($namaItemRambuList as $rambuIndex => $namaItemRambu) {
            $quantityRambu = $quantityRambuList[$rambuIndex] ?? 0;
            $jenisPermintaan = $jenisPermintaanRambuList[$rambuIndex] ?? 'IR';

            if (!empty($namaItemRambu) && $quantityRambu > 0) {
                ItemRambu::create([
                    'project_code' => $projectCode,
                    'nama_item' => $namaItemRambu,
                    'quantity' => $quantityRambu,
                    'jenis_permintaan' => $jenisPermintaan,
                ]);
            }
        }

        // Redirect to 'invoice' including the project_code
        return redirect()->route('invoice', ['project_code' => $projectCode]);
    }


    public function showCurrentProject($project_name)
    {
        $project = Project::where('project_name', $project_name)->firstOrFail();

        $kantongs = Kantong::where('project_code', $project->project_code)->get();
        $accessData = AccessKantong::where('project_code', $project->project_code)->get();
        $itemEntries = ItemEntry::where('project_code', $project->project_code)->get();
        $itemExits = ItemExit::where('project_code', $project->project_code)->get();
        $itemAdmins = ItemAdmin::where('project_code', $project->project_code)->get();
        $itemRambus = ItemRambu::where('project_code', $project->project_code)->get();
        $task = Task::where('project_code', $project->project_code)->get();

        $countitemEntries = ItemEntry::where('project_code', $project->project_code)->count();
        $countitemExits = ItemExit::where('project_code', $project->project_code)->count();
        $countitemAdmins = ItemAdmin::where('project_code', $project->project_code)->count();
        $countitemRambus = ItemRambu::where('project_code', $project->project_code)->count();

        $countitemEntriesSesuai = ItemEntry::where('project_code', $project->project_code)->where('status', 'Sesuai')->count();
        $countitemExitsSesuai = ItemExit::where('project_code', $project->project_code)->where('status', 'Sesuai')->count();
        $countitemAdminsSesuai = ItemAdmin::where('project_code', $project->project_code)->where('status', 'Sesuai')->count();
        $countitemRambusSesuai = ItemRambu::where('project_code', $project->project_code)->where('status', 'Sesuai')->count();

        $totalItemCount = $countitemEntries + $countitemExits + $countitemAdmins + $countitemRambus;
        $totalItemSesuaiCount = $countitemEntriesSesuai + $countitemExitsSesuai + $countitemAdminsSesuai + $countitemRambusSesuai;

        $countTasksProject = $task->count();
        // NEW CODE (CORRECT)
        $finishedStatuses = ['Aktif', 'Terpasang', 'Tidak Pakai'];
        $countFinishedTasksProject = $task->whereIn('status', $finishedStatuses)->count();
        $totalprogress = 0;
        $progressDisplay = '0,00';

        if ($countFinishedTasksProject != 0 || $countTasksProject != 0) {
            if ($countTasksProject > 0) { // Avoid division by zero
                $totalprogress = ($countFinishedTasksProject / $countTasksProject) * 100;
                $progressDisplay = number_format($totalprogress, 2, ',', '.');
            }
        }

        return view('locationpage', [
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
            'jenis_kerjasama' => $project->jenis_kerjasama,
            'status_asset' => $project->status_asset,
            'project_category' => $project->project_category,
            'kantongs' => $kantongs,
            'accessData' => $accessData,
            'itemEntries' => $itemEntries,
            'itemExits' => $itemExits,
            'itemAdmins' => $itemAdmins,
            'itemRambus' => $itemRambus,
            'task' => $task,
            'countTasksProject' => $countTasksProject,
            'countFinishedTasksProject' => $countFinishedTasksProject,
            'totalprogress' => $totalprogress,
            'progressDisplay' => $progressDisplay,
            'countitemEntries' => $countitemEntries,
            'countitemExits' => $countitemExits,
            'countitemAdmins' => $countitemAdmins,
            'countitemRambus' => $countitemRambus,
            'totalItemCount' => $totalItemCount,
            'totalItemSesuaiCount' => $totalItemSesuaiCount
        ]);
    }

    public function updateItemEntry(Request $request)
    {
        $validatedData = $request->validate([
            'id_entry' => 'required',
            'nama_item' => 'required|string',
            'quantity' => 'required|integer',
            'bukti_foto' => 'required|file',
            'status' => 'required|string',
        ]);

        $itemEntry = ItemEntry::where('id_entry', $request->id_entry)->first();

        if (!$itemEntry) {
            return redirect()->back()->withErrors('Item Entry not found.');
        }

        $filePath = $request->file('bukti_foto')->store('bukti_foto', 'public');
        $fileName = basename($filePath);

        $itemEntry->update([
            'nama_item' => $request->nama_item,
            'quantity' => $request->quantity,
            'bukti_foto' => $fileName,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Item Entry updated successfully.');
    }

    public function updateItemExit(Request $request)
    {
        $validatedData = $request->validate([
            'id_exit' => 'required',
            'nama_item' => 'required|string',
            'quantity' => 'required|integer',
            'bukti_foto' => 'required|file',
            'status' => 'required|string',
        ]);

        $itemExit = ItemExit::where('id_exit', $request->id_exit)->first();

        if (!$itemExit) {
            return redirect()->back()->withErrors('Item Exit not found.');
        }

        $filePath = $request->file('bukti_foto')->store('bukti_foto', 'public');
        $fileName = basename($filePath);

        $itemExit->update([
            'nama_item' => $request->nama_item,
            'quantity' => $request->quantity,
            'bukti_foto' => $fileName,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Item Exit updated successfully.');
    }

    public function updateItemAdmin(Request $request)
    {
        $validatedData = $request->validate([
            'id_admin' => 'required',
            'nama_item' => 'required|string',
            'quantity' => 'required|integer',
            'bukti_foto' => 'required|file',
            'status' => 'required|string',
        ]);

        $itemAdmin = ItemAdmin::where('id_admin', $request->id_admin)->first();

        if (!$itemAdmin) {
            return redirect()->back()->withErrors('Item Admin not found.');
        }

        $filePath = $request->file('bukti_foto')->store('bukti_foto', 'public');
        $fileName = basename($filePath);

        $itemAdmin->update([
            'nama_item' => $request->nama_item,
            'quantity' => $request->quantity,
            'bukti_foto' => $fileName,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Item Admin updated successfully.');
    }

    public function updateItemRambu(Request $request)
    {
        $validatedData = $request->validate([
            'id_rambu' => 'required',
            'nama_item' => 'required|string',
            'quantity' => 'required|integer',
            'bukti_foto' => 'required|file',
            'status' => 'required|string',
        ]);

        $itemRambu = ItemRambu::where('id_rambu', $request->id_rambu)->first();

        if (!$itemRambu) {
            return redirect()->back()->withErrors('Item Rambu not found.');
        }

        $filePath = $request->file('bukti_foto')->store('bukti_foto', 'public');
        $fileName = basename($filePath);

        $itemRambu->update([
            'nama_item' => $request->nama_item,
            'quantity' => $request->quantity,
            'bukti_foto' => $fileName,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Item Rambu updated successfully.');
    }


    public function edit($projectCode)
    {
        $project = Project::where('project_code', $projectCode)->firstOrFail();
        $kantongList = Kantong::where('project_code', $projectCode)->get();
        $accessData = AccessKantong::where('project_code', $projectCode)->get()->groupBy('nama_kantong');

        // Fetch existing items from the database
        $itemEntries = ItemEntry::where('project_code', $projectCode)->get()->groupBy('nama_kantong');
        $itemExits = ItemExit::where('project_code', $projectCode)->get()->groupBy('nama_kantong');
        $itemAdmins = ItemAdmin::where('project_code', $projectCode)->get()->groupBy('nama_kantong');
        $itemRambus = ItemRambu::where('project_code', $projectCode)->get();

        return view('edititem', compact('project', 'kantongList', 'accessData', 'itemEntries', 'itemExits', 'itemAdmins', 'itemRambus'));
    }

    public function update(Request $request, $projectCode)
    {
        $project = Project::where('project_code', $projectCode)->firstOrFail();

        // Delete all existing items for this project
        ItemEntry::where('project_code', $projectCode)->delete();
        ItemExit::where('project_code', $projectCode)->delete();
        ItemAdmin::where('project_code', $projectCode)->delete();
        ItemRambu::where('project_code', $projectCode)->delete();

        // Recreate items based on form data (logic similar to store method)
        $kantongList = $request->input('nama_kantong', []);

        foreach ($kantongList as $index => $namaKantong) {
            // Process Item Entry
            $namaItemEntryList = $request->input("nama_item_entry.{$index}", []);
            $quantityEntryList = $request->input("quantity_entry.{$index}", []);
            $jenisPermintaanEntryList = $request->input("jenis_permintaan_entry.{$index}", []);
            if (is_array($namaItemEntryList)) {
                foreach ($namaItemEntryList as $entryIndex => $namaItemEntry) {
                    $quantityEntry = $quantityEntryList[$entryIndex] ?? 0;
                    $jenisPermintaan = $jenisPermintaanEntryList[$entryIndex] ?? 'IR';
                    if (!empty($namaItemEntry) && $quantityEntry > 0) {
                        ItemEntry::create([
                            'project_code' => $projectCode,
                            'nama_kantong' => $namaKantong,
                            'nama_item' => $namaItemEntry,
                            'quantity' => $quantityEntry,
                            'jenis_permintaan' => $jenisPermintaan,
                        ]);
                    }
                }
            }

            // Process Item Exit
            $namaItemExitList = $request->input("nama_item_exit.{$index}", []);
            $quantityExitList = $request->input("quantity_exit.{$index}", []);
            $jenisPermintaanExitList = $request->input("jenis_permintaan_exit.{$index}", []);
            if (is_array($namaItemExitList)) {
                foreach ($namaItemExitList as $exitIndex => $namaItemExit) {
                    $quantityExit = $quantityExitList[$exitIndex] ?? 0;
                    $jenisPermintaan = $jenisPermintaanExitList[$exitIndex] ?? 'IR';
                    if (!empty($namaItemExit) && $quantityExit > 0) {
                        ItemExit::create([
                            'project_code' => $projectCode,
                            'nama_kantong' => $namaKantong,
                            'nama_item' => $namaItemExit,
                            'quantity' => $quantityExit,
                            'jenis_permintaan' => $jenisPermintaan,
                        ]);
                    }
                }
            }

            // Process Item Admin
            $namaItemAdminList = $request->input("nama_item_admin.{$index}", []);
            $quantityAdminList = $request->input("quantity_admin.{$index}", []);
            $jenisPermintaanAdminList = $request->input("jenis_permintaan_admin.{$index}", []);
            if (is_array($namaItemAdminList)) {
                foreach ($namaItemAdminList as $adminIndex => $namaItemAdmin) {
                    $quantityAdmin = $quantityAdminList[$adminIndex] ?? 0;
                    $jenisPermintaan = $jenisPermintaanAdminList[$adminIndex] ?? 'IR';
                    if (!empty($namaItemAdmin) && $quantityAdmin > 0) {
                        ItemAdmin::create([
                            'project_code' => $projectCode,
                            'nama_kantong' => $namaKantong,
                            'nama_item' => $namaItemAdmin,
                            'quantity' => $quantityAdmin,
                            'jenis_permintaan' => $jenisPermintaan,
                        ]);
                    }
                }
            }
        }

        // Process Item Rambu
        $namaItemRambuList = $request->input("nama_item_rambu", []);
        $quantityRambuList = $request->input("quantity_rambu", []);
        $jenisPermintaanRambuList = $request->input("jenis_permintaan_rambu", []);
        if (is_array($namaItemRambuList)) {
            foreach ($namaItemRambuList as $rambuIndex => $namaItemRambu) {
                $quantityRambu = $quantityRambuList[$rambuIndex] ?? 0;
                $jenisPermintaan = $jenisPermintaanRambuList[$rambuIndex] ?? 'IR';
                if (!empty($namaItemRambu) && $quantityRambu > 0) {
                    ItemRambu::create([
                        'project_code' => $projectCode,
                        'nama_item' => $namaItemRambu,
                        'quantity' => $quantityRambu,
                        'jenis_permintaan' => $jenisPermintaan,
                    ]);
                }
            }
        }

        // Redirect back to the project detail page with a success message
        // Ensure you have a route named 'location.page'
        $project = Project::where('project_code', $projectCode)->first();
        return redirect()->route('location.page', ['project_name' => $project->project_name])
            ->with('success', 'Project items updated successfully.');
    }
}
