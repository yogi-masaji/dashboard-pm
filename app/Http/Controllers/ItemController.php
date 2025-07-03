<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\ItemEntry;
use App\Models\ItemExit;
use App\Models\ItemAdmin;
// use App\Models\ItemRambu; // Dihapus
use App\Models\Project;
use App\Models\Kantong;
use App\Models\AccessKantong;
use App\Models\Task;
use Barryvdh\DomPDF\PDF;

class ItemController extends Controller
{

    public function create($projectCode)
    {
        // Mengambil data project berdasarkan project_code
        $project = Project::where('project_code', $projectCode)->firstOrFail();

        // Inisialisasi array untuk item
        $entryItems = [];
        $exitItems = [];
        $adminItems = [];

        // Menentukan daftar item berdasarkan model parkir
        if ($project->model_parkir == 'Semi Manless') {
            $entryItems = [
                'Barrier Gate MX80 Including Loop Detector',
                'Barrier Gate Access Pro',
                'Dispenser Cashless + Monitor',
                'CPU Slim + PCIO 4 Port WCH382',
                'Thermal Printer Epson TM T82II (Incl. Adaptor + Kabel Data)',
                'Booster',
                'Speaker + Amply',
                'IP Camera + Tiang Tinggi + Housing+ Sirine for Vehicle',
                'UPS Manless 1400va',
                'Card Reader STI/MSI Entry',
                'LED Accessories for Barrier Gate (Optional for Access Pro)',
                'VLD Loop Detector for Vehicle',
                'Tombol Touchless + Adaptor',
            ];
            $exitItems = [
                'Barrier Gate MX 80 Incuding Loop Detector',
                'Barrier Gate Access Pro',
                'Computer Workstation',
                'Monitor LCD + VGA Splitter + Kabel VGA for Fee Display',
                'Exit Ticket Printer Epson TM U220D',
                'QR Barcode Scanner Zebra',
                'PPDI Interface',
                'IP Camera + Tiang Pendek + Housing',
                'UPS Manless 1400va',
                'Card Reader STI/MSI (Deduct)',
                'LED Accessories for Barrier Gate (Optional for Access Pro)',
                'Exit Booth',
            ];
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
        } elseif ($project->model_parkir == 'TITO') {
            $entryItems = [
                'Barrier Gate MX 80 Incuding Loop Detector',
                'Barrier Gate Access Pro',
                'Dispenser Cashless',
                'Cpu Cashless + PCIO 4 Port WCH382',
                'Monitor 15,6"',
                'IP Camera for Face',
                'Booster',
                'Speaker + Amply',
                'IP Camera + Tiang Tinggi for Vehicle & Streaming Recording CCTV',
                'UPS Manless 1400va',
                'Card Reader STI/MSI Entry + Sam Brizzi',
                'Intercome PA 2 Kit',
                'LED Accessories for Barrier Gate (Optional for Access Pro)',
                'VLD Loop Detector for Vehicle',
            ];
            $exitItems = [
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
                'Card Reader STI/MSI (Deduct)',
                'Intercome PA 2 Kit',
                'LED Accessories for Barrier Gate (Optional for Access Pro)',
                'Loop Detector for Vehicle',
                'Tombol Touchless + Adaptor',
            ];
            $adminItems = [
                'PC Server',
                'PC Admin',
                'Printer Admin',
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
                'PC for remote',
                'Keyboard + Mouse Wireless for Server Remote',
                'Converter HDMI to VGA Male',
                'Fanvil X1 IP Phone + Headset HT201',
                'Yeaster S20 IP PBX',
                'TV LCD 32" + Bracket 32" for NVR & PC Remote',
                'NVIDIA VGA CARD for PC Remote',
            ];
        } else {
            // Fallback ke daftar item default jika model_parkir tidak diatur
            $entryItems = ['Barrier Gate GS001 Including Loop Detector', 'Dispenser Cashless with LCD Monitor', 'Cpu Cashless / Industrial Mini PC + PCIO 4 Port', 'Thermal Printer EP-802 (Include Adaptor + Kabel Data)', 'UPS Manless 1200 va', 'Card Reader MSI Entry + Sam Brizzi (SAM disediakan oleh Smartpay)', 'IP Camera + Tiang PK + Housing for Face', 'IP Camera + Tiang PM + Housing for CCTV hardware Surveillance', 'Booster', 'Speaker + Amply', 'Intercom PA 2 Kit + Adaptor', 'VLD Loop Detector for Double Loop (Optional Double Loop)', 'Canopy',];
            $exitItems = ['Barrier Gate GS001 Including Loop Detector', 'Dispenser Cashless with LCD Monitor', 'Cpu Cashless / Industrial Mini PC + PCIO 4 Port', 'Thermal Printer EP-802 (Include Adaptor + Kabel Data)', 'QR Barcode Scanner Honeywell', 'UPS Manless 1200 va', 'Card Reader STI Out', 'IP Camera + Tiang PK + Housing for Face', 'IP Camera + Tiang PM + Housing for CCTV hardware Surveillance', 'VLD Loop Detector for Double Loop (Optional Double Loop)', 'Booster', 'Speaker + Amply', 'Intercom PA 2 Kit + Adaptor', 'Canopy',];
            $adminItems = ['PC Server', 'PC Admin', 'CPU Workstation for Remote Server', 'Printer Admin Epson LX - 310', 'QR Barcode Scanner Honeywell', 'Card Reader MSI Entry', 'UPS 2000 VA for Server', 'UPS 1200 VA for Admin', 'UPS 1200 VA for PC Remote Server', 'IP Camera Indoor for Hardware Surveillance', 'NVR 9 Channel', 'Harddisk 4 TB', 'LCD TV 32" + Bracket', 'Mouse Wireless for NVR', 'Kabel HDMI 15 M', 'Keyboard + Mouse Wireless for Remote Server', 'Converter HFMI to VGA Male', 'Fanvil X1 IP Phone', 'Yeaster S20 IP PBX',];
        }

        // Mengirim data yang disederhanakan ke view
        return view('additem', compact('project', 'entryItems', 'exitItems', 'adminItems'));
    }


    public function store(Request $request, $projectCode)
    {
        // Verify project
        $project = Project::where('project_code', $projectCode)->firstOrFail();

        // Logika baru untuk menyimpan item tanpa kantong spesifik
        $defaultKantongName = 'Default'; // Menggunakan nama placeholder

        // ---- Process Item Entry ----
        $namaItemEntryList = $request->input("nama_item_entry", []);
        $quantityEntryList = $request->input("quantity_entry", []);
        $jenisPermintaanEntryList = $request->input("jenis_permintaan_entry", []);

        if (is_array($namaItemEntryList)) {
            foreach ($namaItemEntryList as $entryIndex => $namaItemEntry) {
                $quantityEntry = $quantityEntryList[$entryIndex] ?? 0;
                $jenisPermintaan = $jenisPermintaanEntryList[$entryIndex] ?? 'IR';

                if (!empty($namaItemEntry) && $quantityEntry > 0) {
                    ItemEntry::create([
                        'project_code' => $projectCode,
                        'nama_kantong' => $defaultKantongName,
                        'nama_item' => $namaItemEntry,
                        'quantity' => $quantityEntry,
                        'jenis_permintaan' => $jenisPermintaan,
                    ]);
                }
            }
        }

        // ---- Process Item Exit ----
        $namaItemExitList = $request->input("nama_item_exit", []);
        $quantityExitList = $request->input("quantity_exit", []);
        $jenisPermintaanExitList = $request->input("jenis_permintaan_exit", []);

        if (is_array($namaItemExitList)) {
            foreach ($namaItemExitList as $exitIndex => $namaItemExit) {
                $quantityExit = $quantityExitList[$exitIndex] ?? 0;
                $jenisPermintaan = $jenisPermintaanExitList[$exitIndex] ?? 'IR';

                if (!empty($namaItemExit) && $quantityExit > 0) {
                    ItemExit::create([
                        'project_code' => $projectCode,
                        'nama_kantong' => $defaultKantongName,
                        'nama_item' => $namaItemExit,
                        'quantity' => $quantityExit,
                        'jenis_permintaan' => $jenisPermintaan,
                    ]);
                }
            }
        }

        // ---- Process Item Admin ----
        $namaItemAdminList = $request->input("nama_item_admin", []);
        $quantityAdminList = $request->input("quantity_admin", []);
        $jenisPermintaanAdminList = $request->input("jenis_permintaan_admin", []);

        if (is_array($namaItemAdminList)) {
            foreach ($namaItemAdminList as $adminIndex => $namaItemAdmin) {
                $quantityAdmin = $quantityAdminList[$adminIndex] ?? 0;
                $jenisPermintaan = $jenisPermintaanAdminList[$adminIndex] ?? 'IR';

                if (!empty($namaItemAdmin) && $quantityAdmin > 0) {
                    ItemAdmin::create([
                        'project_code' => $projectCode,
                        'nama_kantong' => $defaultKantongName,
                        'nama_item' => $namaItemAdmin,
                        'quantity' => $quantityAdmin,
                        'jenis_permintaan' => $jenisPermintaan,
                    ]);
                }
            }
        }

        // ---- Process Item Rambu Dihapus ----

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
        // $itemRambus = ItemRambu::where('project_code', $project->project_code)->get(); // Dihapus
        $task = Task::where('project_code', $project->project_code)->get();

        $countitemEntries = ItemEntry::where('project_code', $project->project_code)->count();
        $countitemExits = ItemExit::where('project_code', $project->project_code)->count();
        $countitemAdmins = ItemAdmin::where('project_code', $project->project_code)->count();
        // $countitemRambus = ItemRambu::where('project_code', $project->project_code)->count(); // Dihapus

        $countitemEntriesSesuai = ItemEntry::where('project_code', $project->project_code)->where('status', 'Sesuai')->count();
        $countitemExitsSesuai = ItemExit::where('project_code', $project->project_code)->where('status', 'Sesuai')->count();
        $countitemAdminsSesuai = ItemAdmin::where('project_code', $project->project_code)->where('status', 'Sesuai')->count();
        // $countitemRambusSesuai = ItemRambu::where('project_code', $project->project_code)->where('status', 'Sesuai')->count(); // Dihapus

        $totalItemCount = $countitemEntries + $countitemExits + $countitemAdmins; // Dihapus: + $countitemRambus
        $totalItemSesuaiCount = $countitemEntriesSesuai + $countitemExitsSesuai + $countitemAdminsSesuai; // Dihapus: + $countitemRambusSesuai

        $countTasksProject = $task->count();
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
            'model_parkir' => $project->model_parkir,
            'kantongs' => $kantongs,
            'accessData' => $accessData,
            'itemEntries' => $itemEntries,
            'itemExits' => $itemExits,
            'itemAdmins' => $itemAdmins,
            // 'itemRambus' => $itemRambus, // Dihapus
            'task' => $task,
            'countTasksProject' => $countTasksProject,
            'countFinishedTasksProject' => $countFinishedTasksProject,
            'totalprogress' => $totalprogress,
            'progressDisplay' => $progressDisplay,
            'countitemEntries' => $countitemEntries,
            'countitemExits' => $countitemExits,
            'countitemAdmins' => $countitemAdmins,
            // 'countitemRambus' => $countitemRambus, // Dihapus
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

    // public function updateItemRambu(Request $request) // Method Dihapus
    // {
    //     // ...
    // }


    public function edit($projectCode)
    {
        $project = Project::where('project_code', $projectCode)->firstOrFail();
        $kantongList = Kantong::where('project_code', $projectCode)->get();
        $accessData = AccessKantong::where('project_code', $projectCode)->get()->groupBy('nama_kantong');

        // Fetch existing items from the database
        $itemEntries = ItemEntry::where('project_code', $projectCode)->get()->groupBy('nama_kantong');
        $itemExits = ItemExit::where('project_code', $projectCode)->get()->groupBy('nama_kantong');
        $itemAdmins = ItemAdmin::where('project_code', $projectCode)->get()->groupBy('nama_kantong');
        // $itemRambus = ItemRambu::where('project_code', $projectCode)->get(); // Dihapus

        return view('edititem', compact('project', 'kantongList', 'accessData', 'itemEntries', 'itemExits', 'itemAdmins')); // Dihapus: 'itemRambus'
    }

    public function update(Request $request, $projectCode)
    {
        $project = Project::where('project_code', $projectCode)->firstOrFail();

        // Delete all existing items for this project
        ItemEntry::where('project_code', $projectCode)->delete();
        ItemExit::where('project_code', $projectCode)->delete();
        ItemAdmin::where('project_code', $projectCode)->delete();
        // ItemRambu::where('project_code', $projectCode)->delete(); // Dihapus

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

        // Process Item Rambu Dihapus

        // Redirect back to the project detail page with a success message
        $project = Project::where('project_code', $projectCode)->first();
        return redirect()->route('location.page', ['project_name' => $project->project_name])
            ->with('success', 'Project items updated successfully.');
    }
}
