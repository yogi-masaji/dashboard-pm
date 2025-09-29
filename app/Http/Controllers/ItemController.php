<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\ItemEntry;
use App\Models\ItemExit;
use App\Models\ItemAdmin;
use App\Models\CustomTask;
use App\Models\Project;
use App\Models\Kantong;
use App\Models\AccessKantong;
use App\Models\Task;
use App\Models\TaskV2;
use Barryvdh\DomPDF\PDF;

class ItemController extends Controller
{

    public function create(Request $request, $projectCode)
    {
        $project = Project::where('project_code', $projectCode)->firstOrFail();

        // MODIFIED: Get total PM and PK from the URL, default to 0 if not present
        $total_pm = $request->query('total_pm', 0);
        $total_pk = $request->query('total_pk', 0);

        $entryItems = [];
        $exitItems = [];
        $adminItems = [];

        if ($project->model_parkir == 'Semi Manless') {
            // MODIFIED: Only populate entry items if total_pm > 0
            if ($total_pm > 0) {
                $entryItems = [
                    'Barrier Gate MX 80 Including Loop Detector',
                    'Barrier Gate Access Pro',
                    'Dispenser Cashless + Monitor',
                    'CPU Slim + PCIO 4 Port WCH382',
                    'Thermal Printer Epson TM T82II (Incl. Adaptor + Kabel Data)',
                    'Booster',
                    'Speaker + Amply',
                    'IP Camera + Tiang Tinggi + Sirine for Vehicle',
                    'UPS Manless 1400va',
                    'Card Reader STI/MSI Entry',
                    'LED Accessories for Barrier Gate (Optional for Access Pro)',
                    'VLD Loop Detector for Vehicle',
                    'Tombol Touchless + Adaptor',
                ];
            }
            // MODIFIED: Only populate exit items if total_pk > 0
            if ($total_pk > 0) {
                $exitItems = [
                    'Barrier Gate MX 80 Including Loop Detector',
                    'Barrier Gate Access Pro',
                    'Computer Workstation',
                    'Monitor LCD +Kabel VGA for Free Display',
                    'Exit Ticket Printer Epson TM U220D',
                    'QR Barcode Scanner Zebra',
                    'PPDI Interface',
                    'IP Camera + Tiang Pendek + Housing',
                    'UPS Manless 1400va',
                    'Card Reader STI/MSI (Deduct)',
                    'LED Accessories for Barrier Gate (Optional for Access Pro)',
                    'Exit Booth',
                ];
            }
            $adminItems = [
                'PC Server',
                'PC Admin',
                'Printer Epson L 121',
                'Qr Barcode Scanner Zebra',
                'Card Reader STI Entry + Sam BRI + Casing',
                'UPS for Server',
                'UPS for Admin',
            ];
        } elseif ($project->model_parkir == 'Self Cashier') {
            // MODIFIED: Only populate entry items if total_pm > 0
            if ($total_pm > 0) {
                $entryItems = [
                    'Barrier Gate MX 80 Incuding Loop Detector',
                    'Barrier Gate Access Pro',
                    'Dispenser Cashless',
                    'Cpu Cashless + PCIO 4 Port WCH382',
                    'Monitor 15,6"',
                    'Printer Epson TM-T82ii',
                    'IP Camera for Face',
                    'Booster',
                    'Speaker + Amply',
                    'IP Camera + Tiang Tinggi for Vehicle & Streaming Recording CCTV',
                    'UPS Manless 1400va',
                    'Card Reader STI/MSI Entry + Sam Brizzi',
                    'Intercome PA 2 Kit',
                    'LED Accessories for Barrier Gate (Optional for Access Pro)',
                    'VLD Loop Detector for Vehicle',
                    'Tombol Touchless + Adaptor',
                ];
            }
            // MODIFIED: Only populate exit items if total_pk > 0
            if ($total_pk > 0) {
                $exitItems = [
                    'Barrier Gate MX 80 Incuding Loop Detector',
                    'Barrier Gate Access Pro',
                    'Dispenser Cashless',
                    'Cpu Cashless + PCIO 4 Port WCH382',
                    'Monitor 15,6"',
                    'Printer Epson TM-T82ii',
                    'QR Barcode Scanner Zebra',
                    'IP Camera for Face',
                    'Booster',
                    'Speaker + Amply',
                    'IP Camera + Tiang Tinggi for Vehicle & Streaming Recording CCTV',
                    'UPS Manless 1400va',
                    'Card Reader STI/MSI (Deduct)',
                    'Intercome PA 2 Kit',
                    'LED Accessories for Barrier Gate (Optional for Access Pro)',
                    'Loop Detector for Vehicle',
                    'Tombol Touchless + Adaptor',
                ];
            }
            $adminItems = [
                'PC Server',
                'PC Admin',
                'Printer Admin',
                'QR Barcode Scanner Zebra',
                'Card Reader STI Entry + Sam BRI + Casing',
                'UPS for Server',
                'UPS 1400va For Admin',
                'UPS 1400va For NVR',
                'PC Remote',
                'IP camera indoor',
                'NVR 9 Channel',
                'Harddisk 4 TB',
                'Monitor LCD Zyrex ZM-238T (Touchscreen)',
                'Mouse Wireless for NVR',
                'Kabel HDMI 15 M',
                'PC for remote',
                'Keyboard + Mouse Wireless for Server Remote',
                'Converter HDMI to VGA Male',
                'Fanvil X1 IP Phone + Headset HT201',
                'Yeaster S20 IP PBX',
                'TV LCD 32" + Bracket 32" for NVR & PC Remote',
                'NVIDIA VGA CARD for PC Remote',
            ];
        } elseif ($project->model_parkir == 'TOLL') {
            // ADDED: Logic for TOLL model
            // Items are the same as TITO, but without exit items (no PK)
            if ($total_pm > 0) {
                $entryItems = [
                    'Barrier Gate MX 80 Including Loop Detector',
                    'Barrier Gate Access Pro',
                    'Dispenser Cashless',
                    'Cpu Cashless + PCIO 4 Port WCH382',
                    'Monitor 15,6"',
                    'IP Camera for Face',
                    'Booster',
                    'Speaker + Amply',
                    'IP Camera + Tiang Tinggi for Vehicle & Streaming Recording CCTV',
                    'UPS Manless 1400va',
                    'Card Reader STI/MSI Entry + Sam Brizi',
                    'Intercome PA 2 Kit',
                    'LED Accessories for Barrier Gate (Optional for Access Pro)',
                    'VLD Loop Detector for Vehicle',
                ];
            }

            // No exit items for TOLL model, so $exitItems remains an empty array.

            $adminItems = [
                'PC Server',
                'PC Admin',
                'Printer Admin',
                'Card Reader STI Entry + Sam BRI + Casing',
                'UPS for Server',
                'UPS 1400va for Admin',
                'UPS 1400va for NVR',
                'UPS 1400va for PC Remote',
                'IP Camera Indoor',
                'NVR 9 Channel',
                'Harddisk 4 TB',
                'Monitor LCD Zyrex ZM-238T (Touchscreen)',
                'Mouse Wireless for NVR',
                'Kabel HDMI 15 M',
                'PC for Remote',
                'Keyboard + Mouse Wireless for Server Remote',
                'Converter HDMI to VGA Male',
                'Fanvil X1 IP Phone + Headset HT201',
                'Yeaster S20 IP PBX',
                'TV LCD 32" + Bracket 32" for NVR & PC Remote',
                'NVIDIA VGA CARD for PC Remote',
            ];
        } else { // Default or TITO
            // MODIFIED: Only populate entry items if total_pm > 0
            if ($total_pm > 0) {
                $entryItems = [
                    'Barrier Gate MX 80 Including Loop Detector',
                    'Barrier Gate Access Pro',
                    'Dispenser Cashless',
                    'Cpu Cashless + PCIO 4 Port WCH382',
                    'Monitor 15,6"',
                    'IP Camera for Face',
                    'Booster',
                    'Speaker + Amply',
                    'IP Camera + Tiang Tinggi for Vehicle & Streaming Recording CCTV',
                    'UPS Manless 1400va',
                    'Card Reader STI/MSI Entry + Sam Brizi',
                    'Intercome PA 2 Kit',
                    'LED Accessories for Barrier Gate (Optional for Access Pro)',
                    'VLD Loop Detector for Vehicle',
                ];
            }
            // MODIFIED: Only populate exit items if total_pk > 0
            if ($total_pk > 0) {
                $exitItems = [
                    'Barrier Gate MX 80 Including Loop Detector',
                    'Barrier Gate Access Pro',
                    'Dispenser Cashless',
                    'Cpu Cashless + PCIO 4 Port WCH382',
                    'Monitor 15,6"',
                    'Printer Epson TM-T82ii',
                    'IP Camera for Face',
                    'Booster',
                    'Speaker + Amply',
                    'IP Camera + Tiang Tinggi for Vehicle & Streaming Recording CCTV',
                    'UPS Manless 1400va',
                    'Card Reader STI/MSI (Deduct)',
                    'Intercome PA 2 Kit',
                    'LED Accessories for Barrier Gate (Optional for Access Pro)',
                    'Loop Detector for Vehicle',
                    'Tombol Touchless + Adaptor',
                ];
            }
            $adminItems = [
                'PC Server',
                'PC Admin',
                'Printer Admin',
                'Card Reader STI Entry + Sam BRI + Casing',
                'UPS for Server',
                'UPS 1400va for Admin',
                'UPS 1400va for NVR',
                'UPS 1400va for PC Remote',
                'IP Camera Indoor',
                'NVR 9 Channel',
                'Harddisk 4 TB',
                'Monitor LCD Zyrex ZM-238T (Touchscreen)',
                'Mouse Wireless for NVR',
                'Kabel HDMI 15 M',
                'PC for Remote',
                'Keyboard + Mouse Wireless for Server Remote',
                'Converter HDMI to VGA Male',
                'Fanvil X1 IP Phone + Headset HT201',
                'Yeaster S20 IP PBX',
                'TV LCD 32" + Bracket 32" for NVR & PC Remote',
                'NVIDIA VGA CARD for PC Remote',
            ];
        }

        return view('additem', compact('project', 'entryItems', 'exitItems', 'adminItems', 'total_pm', 'total_pk'));
    }


    public function store(Request $request, $projectCode)
    {
        $project = Project::where('project_code', $projectCode)->firstOrFail();

        Kantong::firstOrCreate(['project_code' => $projectCode, 'nama_kantong' => 'Entry']);
        Kantong::firstOrCreate(['project_code' => $projectCode, 'nama_kantong' => 'Exit']);
        Kantong::firstOrCreate(['project_code' => $projectCode, 'nama_kantong' => 'Admin']);

        // ---- Process Item Entry ----
        $namaItemEntryList = $request->input("nama_item_entry", []);
        $quantityEntryList = $request->input("quantity_entry", []);
        $jenisPermintaanEntryList = $request->input("jenis_permintaan_entry", []);

        if (is_array($namaItemEntryList)) {
            foreach ($namaItemEntryList as $entryIndex => $namaItemEntry) {
                if (!empty($namaItemEntry) && ($quantityEntryList[$entryIndex] ?? 0) > 0) {
                    $item = new ItemEntry;
                    $item->project_code = $projectCode;
                    $item->nama_kantong = 'Entry';
                    $item->nama_item = $namaItemEntry;
                    $item->quantity = $quantityEntryList[$entryIndex];
                    $item->jenis_permintaan = $jenisPermintaanEntryList[$entryIndex] ?? 'IR';
                    $item->save();
                }
            }
        }

        // ---- Process Item Exit ----
        $namaItemExitList = $request->input("nama_item_exit", []);
        $quantityExitList = $request->input("quantity_exit", []);
        $jenisPermintaanExitList = $request->input("jenis_permintaan_exit", []);

        if (is_array($namaItemExitList)) {
            foreach ($namaItemExitList as $exitIndex => $namaItemExit) {
                if (!empty($namaItemExit) && ($quantityExitList[$exitIndex] ?? 0) > 0) {
                    $item = new ItemExit;
                    $item->project_code = $projectCode;
                    $item->nama_kantong = 'Exit';
                    $item->nama_item = $namaItemExit;
                    $item->quantity = $quantityExitList[$exitIndex];
                    $item->jenis_permintaan = $jenisPermintaanExitList[$exitIndex] ?? 'IR';
                    $item->save();
                }
            }
        }

        // ---- Process Item Admin ----
        $namaItemAdminList = $request->input("nama_item_admin", []);
        $quantityAdminList = $request->input("quantity_admin", []);
        $jenisPermintaanAdminList = $request->input("jenis_permintaan_admin", []);

        if (is_array($namaItemAdminList)) {
            foreach ($namaItemAdminList as $adminIndex => $namaItemAdmin) {
                if (!empty($namaItemAdmin) && ($quantityAdminList[$adminIndex] ?? 0) > 0) {
                    $item = new ItemAdmin;
                    $item->project_code = $projectCode;
                    $item->nama_kantong = 'Admin';
                    $item->nama_item = $namaItemAdmin;
                    $item->quantity = $quantityAdminList[$adminIndex];
                    $item->jenis_permintaan = $jenisPermintaanAdminList[$adminIndex] ?? 'IR';
                    $item->save();
                }
            }
        }

        // [FIXED] Redirect to the location page for a consistent user experience
        return redirect()->route('location.page', ['project_name' => $project->project_name])
            ->with('success', 'Project items added successfully.');
    }

    public function invoice(Request $request, $projectCode)
    {
        $project = Project::where('project_code', $projectCode)->firstOrFail();
        $type = $request->input('type', 'IR'); // Get type from URL, default to IR

        // Fetch items based on project_code AND jenis_permintaan
        $itemEntries = ItemEntry::where('project_code', $projectCode)
            ->where('jenis_permintaan', $type)
            ->get();
        $itemExits = ItemExit::where('project_code', $projectCode)
            ->where('jenis_permintaan', $type)
            ->get();
        $itemAdmins = ItemAdmin::where('project_code', $projectCode)
            ->where('jenis_permintaan', $type)
            ->get();

        return view('invoice', [
            'project' => $project,
            'project_code' => $projectCode,
            'type' => $type,
            'itemEntries' => $itemEntries,
            'itemExits' => $itemExits,
            'itemAdmins' => $itemAdmins
        ]);
    }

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
            'notes' => $project->notes,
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

            'task_v2' => $task_v2,
            'customTasks' => $customTasks,
            'task' => collect(),
            'countTasksProject' => $countTasksProject,
            'countFinishedTasksProject' => $countFinishedTasksProject,
            'totalprogress' => $totalprogress,
            'progressDisplay' => $progressDisplay,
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

    /**
     * [NEW] Update a group of items (entry, exit, admin) that share the same name.
     */
    public function updateItemGroup(Request $request)
    {
        $validatedData = $request->validate([
            'original_items' => 'required|json',
            'nama_item' => 'required|string',
            'bukti_foto' => 'nullable|file|image|max:2048', // Make photo optional
            'status' => 'required|string|in:Sesuai,Tidak Sesuai',
        ]);

        $originalItems = json_decode($request->original_items, true);

        if (empty($originalItems)) {
            return redirect()->back()->withErrors('No items to update.');
        }

        $fileName = null;
        if ($request->hasFile('bukti_foto')) {
            $filePath = $request->file('bukti_foto')->store('bukti_foto', 'public');
            $fileName = basename($filePath);
        }

        foreach ($originalItems as $itemData) {
            $model = null;
            switch ($itemData['type']) {
                case 'entry':
                    $model = ItemEntry::find($itemData['id']);
                    break;
                case 'exit':
                    $model = ItemExit::find($itemData['id']);
                    break;
                case 'admin':
                    $model = ItemAdmin::find($itemData['id']);
                    break;
            }

            if ($model) {
                $updateData = [
                    'status' => $request->status,
                ];

                // Only update the photo if a new one is uploaded
                if ($fileName) {
                    $updateData['bukti_foto'] = $fileName;
                }

                $model->update($updateData);
            }
        }

        return redirect()->back()->with('success', 'Item group updated successfully.');
    }


    public function edit(Request $request, $projectCode)
    {
        $project = Project::where('project_code', $projectCode)->firstOrFail();

        // Get total PM and PK for default quantities, similar to create()
        $total_pm = $request->query('total_pm', 1);
        $total_pk = $request->query('total_pk', 1);

        // Fetch existing items from the database without grouping by kantong
        $itemEntries = ItemEntry::where('project_code', $projectCode)->get();
        $itemExits = ItemExit::where('project_code', $projectCode)->get();
        $itemAdmins = ItemAdmin::where('project_code', $projectCode)->get();

        return view('edititem', compact('project', 'itemEntries', 'itemExits', 'itemAdmins', 'total_pm', 'total_pk'));
    }

    public function update(Request $request, $projectCode)
    {
        $project = Project::where('project_code', $projectCode)->firstOrFail();

        // Delete all existing items for this project to resync
        ItemEntry::where('project_code', $projectCode)->delete();
        ItemExit::where('project_code', $projectCode)->delete();
        ItemAdmin::where('project_code', $projectCode)->delete();

        // ---- Process Item Entry ----
        $namaItemEntryList = $request->input("nama_item_entry", []);
        $quantityEntryList = $request->input("quantity_entry", []);
        $jenisPermintaanEntryList = $request->input("jenis_permintaan_entry", []);

        if (is_array($namaItemEntryList)) {
            foreach ($namaItemEntryList as $entryIndex => $namaItemEntry) {
                if (!empty($namaItemEntry) && ($quantityEntryList[$entryIndex] ?? 0) > 0) {
                    $item = new ItemEntry;
                    $item->project_code = $projectCode;
                    $item->nama_kantong = 'Entry';
                    $item->nama_item = $namaItemEntry;
                    $item->quantity = $quantityEntryList[$entryIndex];
                    $item->jenis_permintaan = $jenisPermintaanEntryList[$entryIndex] ?? 'IR';
                    $item->save();
                }
            }
        }

        // ---- Process Item Exit ----
        $namaItemExitList = $request->input("nama_item_exit", []);
        $quantityExitList = $request->input("quantity_exit", []);
        $jenisPermintaanExitList = $request->input("jenis_permintaan_exit", []);

        if (is_array($namaItemExitList)) {
            foreach ($namaItemExitList as $exitIndex => $namaItemExit) {
                if (!empty($namaItemExit) && ($quantityExitList[$exitIndex] ?? 0) > 0) {
                    $item = new ItemExit;
                    $item->project_code = $projectCode;
                    $item->nama_kantong = 'Exit';
                    $item->nama_item = $namaItemExit;
                    $item->quantity = $quantityExitList[$exitIndex];
                    $item->jenis_permintaan = $jenisPermintaanExitList[$exitIndex] ?? 'IR';
                    $item->save();
                }
            }
        }

        // ---- Process Item Admin ----
        $namaItemAdminList = $request->input("nama_item_admin", []);
        $quantityAdminList = $request->input("quantity_admin", []);
        $jenisPermintaanAdminList = $request->input("jenis_permintaan_admin", []);

        if (is_array($namaItemAdminList)) {
            foreach ($namaItemAdminList as $adminIndex => $namaItemAdmin) {
                if (!empty($namaItemAdmin) && ($quantityAdminList[$adminIndex] ?? 0) > 0) {
                    $item = new ItemAdmin;
                    $item->project_code = $projectCode;
                    $item->nama_kantong = 'Admin';
                    $item->nama_item = $namaItemAdmin;
                    $item->quantity = $quantityAdminList[$adminIndex];
                    $item->jenis_permintaan = $jenisPermintaanAdminList[$adminIndex] ?? 'IR';
                    $item->save();
                }
            }
        }

        // Redirect back to the project detail page
        return redirect()->route('location.page', ['project_name' => $project->project_name])
            ->with('success', 'Project items updated successfully.');
    }
}
