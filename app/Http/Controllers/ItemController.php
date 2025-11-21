<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\ItemEntry;
use App\Models\ItemExit;
use App\Models\ItemAdmin;
use App\Models\ItemAsset; // [BARU] Tambahkan model ItemAsset
use App\Models\CustomTask;
use App\Models\Project;
use App\Models\HomHistory;
use App\Models\Kantong;
use App\Models\AccessKantong;
use App\Models\Task;
use App\Models\TaskV2;
use App\Models\ItemLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\PDF;
use Illuminate\Support\Facades\Schema; // [FIX] Import Schema
use Illuminate\Support\Collection; // [BARU] Import Collection

class ItemController extends Controller
{

    public function create(Request $request, $projectCode)
    {
        $project = Project::where('project_code', $projectCode)->firstOrFail();

        // [MODIFIKASI DIMULAI DI SINI]
        // Cek apakah parameter kuantitas ada di URL (alur UI normal)
        $params_exist = $request->has('total_pm') || $request->has('total_pk');

        if ($params_exist) {
            // Flow 1 (dari UI): Ambil dari query (nilainya bisa 0, dan itu disengaja)
            $total_pm = (int)$request->query('total_pm', 0);
            $total_pk = (int)$request->query('total_pk', 0);
        } else {
            // Flow 2 (dari API/Manual): Kuantitas default adalah 1
            // Ini akan memastikan item muncul di view
            $total_pm = 1;
            // Kecuali model TOLL, $total_pk harus 0
            $total_pk = ($project->model_parkir == 'TOLL') ? 0 : 1;
        }

        $add_fastlane = $request->query('add_fastlane', 0);
        $total_fastlane = $request->query('total_fastlane', 0);
        // [MODIFIKASI SELESAI DI SINI]

        $entryItems = [];
        $exitItems = [];
        $adminItems = [];

        // [MODIFIKASI KEDUA]
        // Logika if ($total_pm > 0) dan if ($total_pk > 0) DIHAPUS DARI SINI
        // Daftar item sekarang HANYA bergantung pada model_parkir.

        if ($project->model_parkir == 'Semi Manless') {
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
        } elseif ($project->model_parkir == 'TOLL') {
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
            // No exit items for TOLL model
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
                'NVIDIA VGA CARD for PC Remote',
            ];
        }

        return view('additem', compact(
            'project',
            'entryItems',
            'exitItems',
            'adminItems',
            'total_pm',
            'total_pk',
            'add_fastlane',
            'total_fastlane'
        ));
    }



    public function store(Request $request, $projectCode)
    {
        $project = Project::where('project_code', $projectCode)->firstOrFail();

        // [BARU] Versi pertama selalu 1
        $submissionVersion = 1;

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
                    $item->submission_version = $submissionVersion; // [BARU] Set versi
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
                    $item->submission_version = $submissionVersion; // [BARU] Set versi
                    $item->save();
                }
            }
        }

        // ---- Process Item Admin ----
        $namaItemAdminList = $request->input("nama_item_admin", []);
        $quantityAdminList = $request->input("quantity_admin", []);
        $jenisPermintaanAdminList = $request->input("jenis_permintaan_admin", []); // [DITAMBAHKAN] Ambil 'jenis_permintaan'

        if (is_array($namaItemAdminList)) {
            foreach ($namaItemAdminList as $adminIndex => $namaItemAdmin) {
                if (!empty($namaItemAdmin) && ($quantityAdminList[$adminIndex] ?? 0) > 0) {
                    $item = new ItemAdmin;
                    $item->project_code = $projectCode;
                    $item->nama_kantong = 'Admin';
                    $item->nama_item = $namaItemAdmin;
                    $item->quantity = $quantityAdminList[$adminIndex];
                    $item->submission_version = $submissionVersion; // [BARU] Set versi
                    // [DITAMBAHKAN] Set 'jenis_permintaan' untuk ItemAdmin
                    $item->jenis_permintaan = $jenisPermintaanAdminList[$adminIndex] ?? 'IR';
                    $item->save();
                }
            }
        }

        // [BARU] ---- Process Item Asset ----
        $kantongAssetTitles = $request->input("nama_kantong_asset", []);
        if (is_array($kantongAssetTitles)) {
            foreach ($kantongAssetTitles as $index => $kantongTitle) {
                if (empty($kantongTitle)) continue;

                // Daftarkan kantong baru jika belum ada
                Kantong::firstOrCreate(['project_code' => $projectCode, 'nama_kantong' => $kantongTitle]);

                $namaItemList = $request->input("nama_item_asset_{$index}", []);
                $quantityList = $request->input("quantity_asset_{$index}", []);
                $jenisPermintaanList = $request->input("jenis_permintaan_asset_{$index}", []);

                if (is_array($namaItemList)) {
                    foreach ($namaItemList as $itemIndex => $namaItem) {
                        if (!empty($namaItem) && ($quantityList[$itemIndex] ?? 0) > 0) {
                            ItemAsset::create([
                                'project_code' => $projectCode,
                                'nama_kantong' => $kantongTitle,
                                'nama_item' => $namaItem,
                                'quantity' => $quantityList[$itemIndex],
                                'jenis_permintaan' => $jenisPermintaanList[$itemIndex] ?? 'IR',
                                'submission_version' => $submissionVersion, // [BARU] Set versi
                            ]);
                        }
                    }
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

        // [FIX] Logika filter ItemAdmin diperbaiki
        $itemAdminsQuery = ItemAdmin::where('project_code', $projectCode);
        // Hanya filter by 'jenis_permintaan' jika kolomnya ada di tabel
        if (Schema::hasColumn((new ItemAdmin)->getTable(), 'jenis_permintaan')) {
            $itemAdminsQuery->where('jenis_permintaan', $type);
        } else {
            // Jika kolom tidak ada, asumsikan semua item admin adalah 'IR'.
            // Jadi, jika user minta 'POR', jangan tampilkan item admin sama sekali.
            if ($type == 'POR') {
                $itemAdminsQuery->whereRaw('1 = 0'); // Paksa hasil kosong
            }
        }
        $itemAdmins = $itemAdminsQuery->get();

        // [BARU] Ambil item asset
        $itemAssets = ItemAsset::where('project_code', $projectCode)
            ->where('jenis_permintaan', $type)
            ->get()
            ->groupBy('nama_kantong'); // Kelompokkan berdasarkan kantong

        return view('invoice', [
            'project' => $project,
            'project_code' => $projectCode,
            'type' => $type,
            'itemEntries' => $itemEntries,
            'itemExits' => $itemExits,
            'itemAdmins' => $itemAdmins,
            'itemAssets' => $itemAssets, // [BARU] Kirim ke view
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

        // [MODIFIKASI] Ambil item dari SEMUA versi submission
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
        $groupedItems = $allItems->groupBy('nama_item')->map(function ($items, $nama_item) use ($project) { // [MODIFIKASI] Tambahkan 'use ($project)'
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

            // [BARU] Kumpulkan semua nomor POR/IR unik
            $porIrList = $items->map(function ($item) use ($project) { // [MODIFIKASI] Tambahkan $project
                // [MODIFIKASI] Ambil 'jenis_permintaan'
                $jenis_permintaan = 'IR'; // Default
                if (isset($item->jenis_permintaan)) {
                    $jenis_permintaan = $item->jenis_permintaan;
                } elseif ($item->type == 'admin') {
                    $jenis_permintaan = $item->jenis_permintaan ?? 'IR';
                }

                // [LOGIKA BARU] Sesuai permintaan user:
                // 1. Jika PARKEE, tampilkan "PARKEE"
                if ($jenis_permintaan == 'PARKEE') {
                    return 'PARKEE';
                }

                // 2. Gunakan nomor yang tersimpan di DB jika ada
                if ($jenis_permintaan == 'IR' && !empty($item->nomor_ir)) {
                    return $item->nomor_ir;
                }
                if ($jenis_permintaan == 'POR' && !empty($item->nomor_por)) {
                    return $item->nomor_por;
                }

                // [FALLBACK] Jika nomor di DB kosong (data lama), buat nomor default
                // Tentukan tanggal submission
                // v1 pakai tanggal project, v2+ pakai tanggal item (created_at)
                $submission_date = $item->submission_version == 1 ? $project->created_at : $item->created_at;

                return (object)[
                    'version' => $item->submission_version,
                    'type' => $jenis_permintaan,
                    'date' => $submission_date->format('Y.m.d'),
                ];
            })
                ->unique(function ($item) use ($project) { // [MODIFIKASI] Tambahkan $project
                    // [MODIFIKASI] Handle string "PARKEE" atau object
                    if (is_string($item)) {
                        return $item; // "PARKEE" akan unik
                    }
                    // Buat unik berdasarkan kombinasi versi dan tipe (untuk fallback)
                    return $item->version . '-' . $item->type;
                })
                ->sort() // Urutkan
                ->map(function ($item) use ($project) {
                    // [MODIFIKASI] Jika sudah string (PARKEE/nomor_ir/nomor_por), langsung kembalikan
                    if (is_string($item)) {
                        return $item;
                    }
                    // Format stringnya (hanya untuk fallback)
                    return $item->type . '.' . $item->date . '-' . $project->id_por_ir . '-' . str_pad($item->version, 2, '0', STR_PAD_LEFT);
                })
                ->all(); // ->all() untuk array


            return (object) [
                'nama_item' => $nama_item,
                'quantity' => $totalQuantity,
                'status' => $status,
                'bukti_foto' => $bukti_foto,
                'original_items' => json_encode($original_items), // Pass as JSON string
                'por_ir_list' => $porIrList, // [BARU] Tambahkan list POR/IR
            ];
        })->values(); // Use values() to reset keys to 0, 1, 2...

        $totalItemCount = $groupedItems->count();
        $totalItemSesuaiCount = $groupedItems->where('status', 'Sesuai')->count();
        // =================================================================
        // END: Logic for grouping checklist items
        // =================================================================


        // =================================================================
        // [START PERBAIKAN BUG]
        // =================================================================
        // Filter $task_v2 agar HANYA berisi task PM, PK, dan Office untuk halaman ini.
        $it_tasks_only = $task_v2->whereIn('tipe_gate', ['PM', 'PK', 'OFFICE']);

        // Hitung progres berdasarkan TaskV2 yang sudah difilter
        $countTasksProject = $it_tasks_only->count(); // [DIUBAH]
        $finishedStatuses = ['Aktif', 'Terpasang', 'Tidak Pakai'];
        $countFinishedTasksProject = $it_tasks_only->whereIn('status', $finishedStatuses)->count(); // [DIUBAH]

        $totalprogress = 0;
        $progressDisplay = '0,00';

        if ($countTasksProject > 0) { // Hindari pembagian dengan nol
            $totalprogress = ($countFinishedTasksProject / $countTasksProject) * 100;
            $progressDisplay = number_format($totalprogress, 2, ',', '.');
        }
        // =================================================================
        // [END PERBAIKAN BUG]
        // =================================================================


        // =================================================================
        // [FIX DI SINI] Hitung total Gate/Asset untuk teks display
        // =================================================================

        // 1. Pisahkan task PM/PK dan task Office (gunakan $it_tasks_only)
        $pm_pk_tasks = $it_tasks_only->whereIn('tipe_gate', ['PM', 'PK']);
        $office_tasks = $it_tasks_only->where('tipe_gate', 'OFFICE');

        // [BARU] Hitung jumlah task untuk debugging (gunakan $it_tasks_only)
        $count_pm_tasks = $it_tasks_only->where('tipe_gate', 'PM')->count();
        $count_pk_tasks = $it_tasks_only->where('tipe_gate', 'PK')->count();
        $count_office_tasks = $office_tasks->count();


        // 2. Hitung total "Things" (Gate/Asset) yang dibuat
        $countGates = $pm_pk_tasks->pluck('nama_gate')->unique()->count();
        $countOfficeAssets = $office_tasks->count();
        $totalThingsCreated = $countGates + $countOfficeAssets; // Ini adalah total "Y"

        // 3. Hitung "Things" (Gate/Asset) yang sudah selesai

        // 3a. Hitung Office Asset yang selesai (mudah, 1 task = 1 asset)
        $finishedOfficeAssets = $office_tasks->whereIn('status', $finishedStatuses)->count();

        // 3b. Hitung Gate yang selesai (sedikit lebih kompleks)
        $gatesGrouped = $pm_pk_tasks->groupBy('nama_gate');
        $finishedGates = 0;

        foreach ($gatesGrouped as $gateName => $tasksInGate) {
            if ($tasksInGate->count() == 0) continue; // Lewati jika grup kosong (seharusnya tidak terjadi)

            // Cek apakah SEMUA task dalam grup ini memiliki status selesai
            $allDone = $tasksInGate->every(function ($task) use ($finishedStatuses) {
                return in_array($task->status, $finishedStatuses);
            });

            if ($allDone) {
                $finishedGates++;
            }
        }

        // 4. Total "Things" yang Selesai
        $totalThingsFinished = $finishedGates + $finishedOfficeAssets; // Ini adalah total "X"
        // =================================================================
        // AKHIR BLOK FIX
        // =================================================================


        $latestHom = HomHistory::where('project_code', $project->project_code)
            ->orderBy('created_at', 'desc')
            ->first();

        $latestHomName = $latestHom ? $latestHom->original_name : 'Belum ada file HOM';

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

            'task_v2' => $task_v2, // Tetap kirim $task_v2 (lengkap) ke view untuk tab
            'customTasks' => $customTasks,
            'task' => collect(),
            'countTasksProject' => $countTasksProject, // [DIUBAH] Kirim hasil filter
            'countFinishedTasksProject' => $countFinishedTasksProject, // [DIUBAH] Kirim hasil filter
            'totalprogress' => $totalprogress,
            'progressDisplay' => $progressDisplay,
            'totalItemCount' => $totalItemCount,
            'totalItemSesuaiCount' => $totalItemSesuaiCount,
            'latestHomName' => $latestHomName,

            // [TAMBAHKAN 2 BARIS INI] Variabel baru untuk display teks
            'totalThingsCreated' => $totalThingsCreated,
            'totalThingsFinished' => $totalThingsFinished,

            // [BARU] Variabel untuk debugging jumlah task
            'count_pm_tasks' => $count_pm_tasks,
            'count_pk_tasks' => $count_pk_tasks,
            'count_office_tasks' => $count_office_tasks,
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
                case 'asset': // [BARU] Handle tipe asset
                    $model = ItemAsset::find($itemData['id']);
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

        // [MODIFIKASI] Ambil semua item, lalu kelompokkan berdasarkan versi
        $itemEntries = ItemEntry::where('project_code', $projectCode)->get()->groupBy('submission_version');
        $itemExits = ItemExit::where('project_code', $projectCode)->get()->groupBy('submission_version');
        $itemAdmins = ItemAdmin::where('project_code', $projectCode)->get()->groupBy('submission_version');
        $itemAssets = ItemAsset::where('project_code', $projectCode)->get()->groupBy('submission_version');

        // [BARU] Gabungkan semua kunci versi untuk mendapatkan daftar lengkap
        $allVersionKeys = $itemEntries->keys()
            ->merge($itemExits->keys())
            ->merge($itemAdmins->keys())
            ->merge($itemAssets->keys())
            ->unique()
            ->sort();

        // [BARU] Jika tidak ada item sama sekali, default ke array kosong
        if ($allVersionKeys->isEmpty()) {
            // Ini seharusnya tidak terjadi jika 'store' sudah benar, tapi sebagai pengaman
            // Sebenarnya, jika kosong, harus redirect ke 'additem'
            $itemCount = ItemEntry::where('project_code', $projectCode)->count() +
                ItemExit::where('project_code', $projectCode)->count() +
                ItemAdmin::where('project_code', $projectCode)->count() +
                ItemAsset::where('project_code', $projectCode)->count();

            if ($itemCount == 0) {
                // Mungkin lebih baik redirect ke additem jika belum ada item sama sekali
                // return redirect()->route('additem', ['project_code' => $projectCode]); 
                // Untuk saat ini, kirim data kosong saja
            }
        }

        // [BARU] Susun data berdasarkan versi untuk view
        $versionsData = new Collection();
        foreach ($allVersionKeys as $version) {
            $versionsData[$version] = [
                'itemEntries' => $itemEntries->get($version, collect()),
                'itemExits' => $itemExits->get($version, collect()),
                'itemAdmins' => $itemAdmins->get($version, collect()),
                // Penting: Kelompokkan lagi item asset berdasarkan nama kantong *di dalam* versi
                'itemAssets' => $itemAssets->get($version, collect())->groupBy('nama_kantong'),
            ];
        }

        return view('edititem', compact('project', 'versionsData', 'total_pm', 'total_pk'));
    }

    // [MODIFIED] update function rewritten to log changes
    public function update(Request $request, $projectCode)
    {
        $project = Project::where('project_code', $projectCode)->firstOrFail();
        $userId = Auth::id();

        // [BARU] Ambil versi submission dari form
        $submissionVersion = $request->input('submission_version');
        if (!$submissionVersion) {
            // Fallback jika 'submission_version' tidak dikirim (seharusnya tidak terjadi)
            return redirect()->back()->with('error', 'Versi submission tidak ditemukan.');
        }

        // [BARU] Ambil dua input header global
        $headerNomorPor = $request->input('header_nomor_por');
        $headerNomorIr = $request->input('header_nomor_ir');

        // Helper function to log changes
        $logChange = function ($action, $item, $field = null, $oldValue = null, $newValue = null) use ($userId, $projectCode, $submissionVersion) {
            ItemLog::create([
                'user_id' => $userId,
                'project_code' => $projectCode,
                'nama_item' => $item->nama_item,
                'kantong' => $item->nama_kantong,
                'action' => $action . ' (V' . $submissionVersion . ')', // Tambahkan info versi ke log
                'field_changed' => $field,
                'old_value' => $oldValue,
                'new_value' => $newValue,
            ]);
        };

        // --- Process Updates, Creates, and Deletes ---
        // [MODIFIKASI] Kirim $submissionVersion dan $headerNomorPor/Ir ke helper
        $this->processItems($request, 'entry', ItemEntry::class, $projectCode, $submissionVersion, $logChange, $headerNomorPor, $headerNomorIr);
        $this->processItems($request, 'exit', ItemExit::class, $projectCode, $submissionVersion, $logChange, $headerNomorPor, $headerNomorIr);
        $this->processItems($request, 'admin', ItemAdmin::class, $projectCode, $submissionVersion, $logChange, $headerNomorPor, $headerNomorIr);
        $this->processAssetItems($request, $projectCode, $submissionVersion, $logChange, $headerNomorPor, $headerNomorIr); // [BARU] Proses item asset

        // Redirect back to the project detail page
        return redirect()->route('location.page', ['project_name' => $project->project_name])
            ->with('success', 'Item pengajuan (Versi ' . $submissionVersion . ') berhasil diperbarui.');
    }

    // [BARU] Helper function to process items for update
    private function processItems(Request $request, $type, $modelClass, $projectCode, $submissionVersion, callable $logChange, $headerNomorPor, $headerNomorIr)
    {
        $kantongName = ucfirst($type);

        // Get submitted items from request
        $submittedItems = [];
        $namaItemList = $request->input("nama_item_{$type}", []);
        $quantityList = $request->input("quantity_{$type}", []);
        $jenisPermintaanList = $request->input("jenis_permintaan_{$type}", []);
        // [DIHAPUS] $nomorPorList = $request->input("nomor_por_{$type}", []);
        // [DIHAPUS] $nomorIrList = $request->input("nomor_ir_{$type}", []);

        if (is_array($namaItemList)) {
            foreach ($namaItemList as $index => $namaItem) {
                if (!empty($namaItem) && ($quantityList[$index] ?? 0) > 0) {
                    $submittedItems[$namaItem] = [
                        'nama_item' => $namaItem,
                        'quantity' => $quantityList[$index],
                        'jenis_permintaan' => $jenisPermintaanList[$index] ?? 'IR',
                        // [DIHAPUS] 'nomor_por' => $nomorPorList[$index] ?? null,
                        // [DIHAPUS] 'nomor_ir' => $nomorIrList[$index] ?? null,
                    ];
                }
            }
        }

        // Get existing items from DB, keyed by item name for easy lookup
        // [MODIFIKASI] Filter berdasarkan submission_version
        $existingItems = $modelClass::where('project_code', $projectCode)
            ->where('submission_version', $submissionVersion)
            ->get()
            ->keyBy('nama_item');

        // Find items to update or create
        foreach ($submittedItems as $namaItem => $submittedData) {
            if ($existingItems->has($namaItem)) {
                // --- UPDATE ---
                $item = $existingItems->pull($namaItem); // Use pull to remove it from collection after processing

                // Check for changes and log them
                $dirty = false; // Flag to track changes
                if ($item->quantity != $submittedData['quantity']) {
                    $logChange('Updated', $item, 'quantity', $item->quantity, $submittedData['quantity']);
                    $item->quantity = $submittedData['quantity'];
                    $dirty = true;
                }

                // [FIX] Ganti 'property_exists' dengan 'Schema::hasColumn'
                // Ini akan mengupdate properti jika kolomnya ada di DB, tanpa bergantung pada $fillable
                // [MODIFIKASI] Cek 'jenis_permintaan' - ini sekarang akan berfungsi untuk ItemAdmin juga
                if (Schema::hasColumn($item->getTable(), 'jenis_permintaan') && $item->jenis_permintaan != $submittedData['jenis_permintaan']) {
                    $logChange('Updated', $item, 'jenis_permintaan', $item->jenis_permintaan, $submittedData['jenis_permintaan']);
                    $item->jenis_permintaan = $submittedData['jenis_permintaan'];
                    $dirty = true;
                }

                // [MODIFIKASI] Cek dan update nomor_por / nomor_ir berdasarkan header
                if ($item->jenis_permintaan == 'POR' && $item->nomor_por != $headerNomorPor) {
                    $logChange('Updated', $item, 'nomor_por', $item->nomor_por, $headerNomorPor);
                    $item->nomor_por = $headerNomorPor;
                    $dirty = true;
                }
                if ($item->jenis_permintaan == 'IR' && $item->nomor_ir != $headerNomorIr) {
                    $logChange('Updated', $item, 'nomor_ir', $item->nomor_ir, $headerNomorIr);
                    $item->nomor_ir = $headerNomorIr;
                    $dirty = true;
                }
                // [DIHAPUS] Cek per item
                // if ($item->nomor_por != $submittedData['nomor_por']) { ... }
                // if ($item->nomor_ir != $submittedData['nomor_ir']) { ... }


                if ($dirty) { // Save only if there are actual changes
                    $item->save();
                }
            } else {
                // --- CREATE ---
                $newItemData = [
                    'project_code' => $projectCode,
                    'nama_kantong' => $kantongName,
                    'nama_item' => $submittedData['nama_item'],
                    'quantity' => $submittedData['quantity'],
                    'submission_version' => $submissionVersion, // [MODIFIKASI] Set versi
                    // [DIHAPUS] 'nomor_por' => $submittedData['nomor_por'],
                    // [DIHAPUS] 'nomor_ir' => $submittedData['nomor_ir'],
                ];

                // Cek $fillable tetap penting untuk 'create' (mass assignment)
                // Ini sekarang akan otomatis bekerja untuk 'jenis_permintaan' di ItemAdmin
                if (in_array('jenis_permintaan', (new $modelClass)->getFillable())) {
                    $newItemData['jenis_permintaan'] = $submittedData['jenis_permintaan'];
                }

                // [BARU] Tambahkan nomor_por atau nomor_ir berdasarkan jenis_permintaan
                if ($submittedData['jenis_permintaan'] == 'POR') {
                    $newItemData['nomor_por'] = $headerNomorPor;
                }
                if ($submittedData['jenis_permintaan'] == 'IR') {
                    $newItemData['nomor_ir'] = $headerNomorIr;
                }

                $newItem = $modelClass::create($newItemData);

                // [FIX] Jika 'jenis_permintaan' tidak ada di $fillable TAPI ada di tabel, set manual
                // Blok ini sekarang seharusnya tidak berjalan untuk ItemAdmin karena kita sudah menambahkannya ke $fillable
                if (!in_array('jenis_permintaan', $newItem->getFillable()) && Schema::hasColumn($newItem->getTable(), 'jenis_permintaan')) {
                    $newItem->jenis_permintaan = $submittedData['jenis_permintaan'];
                    $newItem->save(); // Simpan lagi untuk set 'jenis_permintaan'
                    // Log terpisah untuk 'jenis_permintaan'
                    $logChange('Created', $newItem, 'Item Baru & Jenis Permintaan', null, $newItem->nama_item . ' (Qty: ' . $newItem->quantity . ', Jenis: ' . $newItem->jenis_permintaan . ')');
                } else {
                    // Log creation (normal)
                    $logChange('Created', $newItem, 'Item Baru', null, $newItem->nama_item . ' (Qty: ' . $newItem->quantity . ')');
                }
            }
        }

        // --- DELETE ---
        // Any items left in $existingItems were not submitted, so they should be deleted.
        foreach ($existingItems as $itemToDelete) {
            $logChange('Deleted', $itemToDelete, 'Item Dihapus', $itemToDelete->nama_item, null);
            $itemToDelete->delete();
        }
    }

    // [BARU] Helper function to process dynamic asset items for update
    private function processAssetItems(Request $request, $projectCode, $submissionVersion, callable $logChange, $headerNomorPor, $headerNomorIr)
    {
        // Get all submitted kantong titles
        $submittedKantongTitles = $request->input("nama_kantong_asset", []);
        if (!is_array($submittedKantongTitles)) $submittedKantongTitles = [];

        // Get all existing asset items from DB, grouped by kantong
        // [MODIFIKASI] Filter berdasarkan submission_version
        $existingKantongs = ItemAsset::where('project_code', $projectCode)
            ->where('submission_version', $submissionVersion)
            ->get()
            ->groupBy('nama_kantong');
        $existingKantongTitles = $existingKantongs->keys()->toArray();

        $processedKantongTitles = [];

        foreach ($submittedKantongTitles as $index => $kantongTitle) {
            if (empty($kantongTitle)) continue;

            $processedKantongTitles[] = $kantongTitle; // Mark as processed

            // Get submitted items for this specific kantong
            $submittedItems = [];
            $namaItemList = $request->input("nama_item_asset_{$index}", []);
            $quantityList = $request->input("quantity_asset_{$index}", []);
            $jenisPermintaanList = $request->input("jenis_permintaan_asset_{$index}", []);
            // [DIHAPUS] $nomorPorList = $request->input("nomor_por_asset_{$index}", []);
            // [DIHAPUS] $nomorIrList = $request->input("nomor_ir_asset_{$index}", []);

            if (is_array($namaItemList)) {
                foreach ($namaItemList as $itemIndex => $namaItem) {
                    if (!empty($namaItem) && ($quantityList[$itemIndex] ?? 0) > 0) {
                        $submittedItems[$namaItem] = [
                            'nama_item' => $namaItem,
                            'quantity' => $quantityList[$itemIndex],
                            'jenis_permintaan' => $jenisPermintaanList[$itemIndex] ?? 'IR',
                            // [DIHAPUS] 'nomor_por' => $nomorPorList[$itemIndex] ?? null,
                            // [DIHAPUS] 'nomor_ir' => $nomorIrList[$itemIndex] ?? null,
                        ];
                    }
                }
            }

            // Check if this is a new kantong or existing one
            if ($existingKantongs->has($kantongTitle)) {
                // --- UPDATE EXISTING KANTONG ---
                $existingItemsInKantong = $existingKantongs->get($kantongTitle)->keyBy('nama_item');

                foreach ($submittedItems as $namaItem => $submittedData) {
                    if ($existingItemsInKantong->has($namaItem)) {
                        // --- UPDATE ITEM ---
                        $item = $existingItemsInKantong->pull($namaItem);

                        $dirty = false;
                        if ($item->quantity != $submittedData['quantity']) {
                            $logChange('Updated', $item, 'quantity', $item->quantity, $submittedData['quantity']);
                            $item->quantity = $submittedData['quantity'];
                            $dirty = true;
                        }
                        if ($item->jenis_permintaan != $submittedData['jenis_permintaan']) {
                            $logChange('Updated', $item, 'jenis_permintaan', $item->jenis_permintaan, $submittedData['jenis_permintaan']);
                            $item->jenis_permintaan = $submittedData['jenis_permintaan'];
                            $dirty = true;
                        }

                        // [MODIFIKASI] Cek dan update nomor_por / nomor_ir berdasarkan header
                        if ($item->jenis_permintaan == 'POR' && $item->nomor_por != $headerNomorPor) {
                            $logChange('Updated', $item, 'nomor_por', $item->nomor_por, $headerNomorPor);
                            $item->nomor_por = $headerNomorPor;
                            $dirty = true;
                        }
                        if ($item->jenis_permintaan == 'IR' && $item->nomor_ir != $headerNomorIr) {
                            $logChange('Updated', $item, 'nomor_ir', $item->nomor_ir, $headerNomorIr);
                            $item->nomor_ir = $headerNomorIr;
                            $dirty = true;
                        }
                        // [DIHAPUS] Cek per item
                        // if ($item->nomor_por != $submittedData['nomor_por']) { ... }
                        // if ($item->nomor_ir != $submittedData['nomor_ir']) { ... }

                        if ($dirty) $item->save();
                    } else {
                        // --- CREATE NEW ITEM ---
                        $newItemData = [
                            'project_code' => $projectCode,
                            'nama_kantong' => $kantongTitle,
                            'nama_item' => $submittedData['nama_item'],
                            'quantity' => $submittedData['quantity'],
                            'jenis_permintaan' => $submittedData['jenis_permintaan'],
                            'submission_version' => $submissionVersion, // [MODIFIKASI] Set versi
                            // [DIHAPUS] 'nomor_por' => $submittedData['nomor_por'],
                            // [DIHAPUS] 'nomor_ir' => $submittedData['nomor_ir'],
                        ];

                        // [BARU] Tambahkan nomor_por atau nomor_ir berdasarkan jenis_permintaan
                        if ($submittedData['jenis_permintaan'] == 'POR') {
                            $newItemData['nomor_por'] = $headerNomorPor;
                        }
                        if ($submittedData['jenis_permintaan'] == 'IR') {
                            $newItemData['nomor_ir'] = $headerNomorIr;
                        }

                        $newItem = ItemAsset::create($newItemData);
                        $logChange('Created', $newItem, 'Item Baru', null, $newItem->nama_item . ' (Qty: ' . $newItem->quantity . ')');
                    }
                }

                // --- DELETE ITEMS ---
                foreach ($existingItemsInKantong as $itemToDelete) {
                    $logChange('Deleted', $itemToDelete, 'Item Dihapus', $itemToDelete->nama_item, null);
                    $itemToDelete->delete();
                }
            } else {
                // --- CREATE NEW KANTONG (and all its items) ---
                Kantong::firstOrCreate(['project_code' => $projectCode, 'nama_kantong' => $kantongTitle]);
                foreach ($submittedItems as $namaItem => $submittedData) {
                    $newItemData = [
                        'project_code' => $projectCode,
                        'nama_kantong' => $kantongTitle,
                        'nama_item' => $submittedData['nama_item'],
                        'quantity' => $submittedData['quantity'],
                        'jenis_permintaan' => $submittedData['jenis_permintaan'],
                        'submission_version' => $submissionVersion, // [MODIFIKASI] Set versi
                        // [DIHAPUS] 'nomor_por' => $submittedData['nomor_por'],
                        // [DIHAPUS] 'nomor_ir' => $submittedData['nomor_ir'],
                    ];

                    // [BARU] Tambahkan nomor_por atau nomor_ir berdasarkan jenis_permintaan
                    if ($submittedData['jenis_permintaan'] == 'POR') {
                        $newItemData['nomor_por'] = $headerNomorPor;
                    }
                    if ($submittedData['jenis_permintaan'] == 'IR') {
                        $newItemData['nomor_ir'] = $headerNomorIr;
                    }

                    $newItem = ItemAsset::create($newItemData);
                    $logChange('Created', $newItem, 'Kantong & Item Baru', null, $kantongTitle . ' / ' . $newItem->nama_item);
                }
            }
        }

        // --- DELETE KANTONGS ---
        // Any existing kantong titles not in the submitted list must be deleted
        $kantongsToDelete = array_diff($existingKantongTitles, $processedKantongTitles);
        foreach ($kantongsToDelete as $kantongTitle) {
            // Hapus dari ItemAsset
            $items = $existingKantongs->get($kantongTitle);
            foreach ($items as $itemToDelete) {
                $logChange('Deleted', $itemToDelete, 'Kantong Dihapus', $itemToDelete->nama_kantong . ' / ' . $itemToDelete->nama_item, null);
                $itemToDelete->delete();
            }
            // Hapus dari tabel Kantong
            Kantong::where('project_code', $projectCode)->where('nama_kantong', $kantongTitle)->delete();
        }
    }


    // [BARU] Method to show log dates
    public function showLogDates(Request $request, $projectCode)
    {
        $project = Project::where('project_code', $projectCode)->firstOrFail();

        $dates = ItemLog::where('project_code', $projectCode)
            ->select(DB::raw('DATE(created_at) as log_date'))
            ->distinct()
            ->orderBy('log_date', 'desc')
            ->pluck('log_date');

        return view('item_log_dates', compact('project', 'dates'));
    }

    // [BARU] Method to show logs for a specific date
    public function showLogByDate(Request $request, $projectCode, $date)
    {
        $project = Project::where('project_code', $projectCode)->firstOrFail();

        $logs = ItemLog::with('user')
            ->where('project_code', $projectCode)
            ->whereDate('created_at', $date)
            ->orderBy('created_at', 'asc')
            ->get();

        return view('item_log_details', compact('project', 'date', 'logs'));
    }

    // [BARU] Helper untuk mendapatkan versi terbaru
    private function getLatestVersion($projectCode)
    {
        $v1 = ItemEntry::where('project_code', $projectCode)->max('submission_version');
        $v2 = ItemExit::where('project_code', $projectCode)->max('submission_version');
        $v3 = ItemAdmin::where('project_code', $projectCode)->max('submission_version');
        $v4 = ItemAsset::where('project_code', $projectCode)->max('submission_version');

        return max($v1, $v2, $v3, $v4, 1); // Default ke 1 jika tidak ada data
    }

    /**
     * [BARU] Menampilkan form untuk membuat submission baru,
     * pre-filled dengan data dari versi terbaru.
     */
    public function createSubmission(Request $request, $projectCode)
    {
        $project = Project::where('project_code', $projectCode)->firstOrFail();

        // Dapatkan versi terbaru
        $latestVersion = $this->getLatestVersion($projectCode);

        // Ambil data dari versi terbaru
        $itemEntries = ItemEntry::where('project_code', $projectCode)->where('submission_version', $latestVersion)->get();
        $itemExits = ItemExit::where('project_code', $projectCode)->where('submission_version', $latestVersion)->get();
        $itemAdmins = ItemAdmin::where('project_code', $projectCode)->where('submission_version', $latestVersion)->get();
        $itemAssets = ItemAsset::where('project_code', $projectCode)->where('submission_version', $latestVersion)->get()->groupBy('nama_kantong');

        // Dapatkan nomor versi berikutnya
        $newVersion = $latestVersion + 1;

        // Kirim data ke view baru (misal: 'createsubmission.blade.php')
        // View ini akan mirip dengan 'edititem' atau 'additem'
        return view('createsubmission', compact(
            'project',
            'itemEntries',
            'itemExits',
            'itemAdmins',
            'itemAssets',
            'newVersion'
        ));
    }

    /**
     * [BARU] Menyimpan data dari form 'createSubmission' sebagai versi baru.
     */
    public function storeSubmission(Request $request, $projectCode)
    {
        $project = Project::where('project_code', $projectCode)->firstOrFail();

        // Dapatkan nomor versi baru dari helper
        $newVersion = $this->getLatestVersion($projectCode) + 1;

        // Pastikan kantong default ada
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
                    ItemEntry::create([
                        'project_code' => $projectCode,
                        'nama_kantong' => 'Entry',
                        'nama_item' => $namaItemEntry,
                        'quantity' => $quantityEntryList[$entryIndex],
                        'jenis_permintaan' => $jenisPermintaanEntryList[$entryIndex] ?? 'IR',
                        'submission_version' => $newVersion, // [BARU] Set versi baru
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
                if (!empty($namaItemExit) && ($quantityExitList[$exitIndex] ?? 0) > 0) {
                    ItemExit::create([
                        'project_code' => $projectCode,
                        'nama_kantong' => 'Exit',
                        'nama_item' => $namaItemExit,
                        'quantity' => $quantityExitList[$exitIndex],
                        'jenis_permintaan' => $jenisPermintaanExitList[$exitIndex] ?? 'IR',
                        'submission_version' => $newVersion, // [BARU] Set versi baru
                    ]);
                }
            }
        }

        // ---- Process Item Admin ----
        $namaItemAdminList = $request->input("nama_item_admin", []);
        $quantityAdminList = $request->input("quantity_admin", []);
        $jenisPermintaanAdminList = $request->input("jenis_permintaan_admin", []); // [DITAMBAHKAN]

        if (is_array($namaItemAdminList)) {
            foreach ($namaItemAdminList as $adminIndex => $namaItemAdmin) {
                if (!empty($namaItemAdmin) && ($quantityAdminList[$adminIndex] ?? 0) > 0) {
                    ItemAdmin::create([
                        'project_code' => $projectCode,
                        'nama_kantong' => 'Admin',
                        'nama_item' => $namaItemAdmin,
                        'quantity' => $quantityAdminList[$adminIndex],
                        'submission_version' => $newVersion, // [BARU] Set versi baru
                        'jenis_permintaan' => $jenisPermintaanAdminList[$adminIndex] ?? 'IR', // [DITAMBAHKAN]
                    ]);
                }
            }
        }

        // [BARU] ---- Process Item Asset ----
        $kantongAssetTitles = $request->input("nama_kantong_asset", []);
        if (is_array($kantongAssetTitles)) {
            foreach ($kantongAssetTitles as $index => $kantongTitle) {
                if (empty($kantongTitle)) continue;

                Kantong::firstOrCreate(['project_code' => $projectCode, 'nama_kantong' => $kantongTitle]);

                $namaItemList = $request->input("nama_item_asset_{$index}", []);
                $quantityList = $request->input("quantity_asset_{$index}", []);
                $jenisPermintaanList = $request->input("jenis_permintaan_asset_{$index}", []);

                if (is_array($namaItemList)) {
                    foreach ($namaItemList as $itemIndex => $namaItem) {
                        if (!empty($namaItem) && ($quantityList[$itemIndex] ?? 0) > 0) {
                            ItemAsset::create([
                                'project_code' => $projectCode,
                                'nama_kantong' => $kantongTitle,
                                'nama_item' => $namaItem,
                                'quantity' => $quantityList[$itemIndex],
                                'jenis_permintaan' => $jenisPermintaanList[$itemIndex] ?? 'IR',
                                'submission_version' => $newVersion, // [BARU] Set versi baru
                            ]);
                        }
                    }
                }
            }
        }

        // [BARU] Redirect kembali ke halaman edit utama, yang sekarang akan menampilkan versi baru
        return redirect()->route('edititem', ['project_code' => $projectCode])
            ->with('success', 'Pengajuan Versi ' . $newVersion . ' berhasil dibuat.');
    }

    /**
     * [BARU] Menghapus seluruh submission berdasarkan versi.
     */
    public function destroySubmission(Request $request, $projectCode, $version)
    {
        // Pastikan project ada
        $project = Project::where('project_code', $projectCode)->firstOrFail();

        // Mulai transaksi database untuk memastikan atomisitas
        DB::beginTransaction();

        try {
            // Hapus item entry pada versi tersebut
            ItemEntry::where('project_code', $projectCode)
                ->where('submission_version', $version)
                ->delete();

            // Hapus item exit pada versi tersebut
            ItemExit::where('project_code', $projectCode)
                ->where('submission_version', $version)
                ->delete();

            // Hapus item admin pada versi tersebut
            ItemAdmin::where('project_code', $projectCode)
                ->where('submission_version', $version)
                ->delete();

            // Hapus item asset pada versi tersebut
            ItemAsset::where('project_code', $projectCode)
                ->where('submission_version', $version)
                ->delete();

            // [OPSIONAL] Log tindakan ini (jika diperlukan)
            // ItemLog::create([...]); 

            DB::commit();

            return redirect()->route('edititem', ['project_code' => $projectCode])
                ->with('success', 'Pengajuan versi ' . $version . ' beserta seluruh itemnya berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus pengajuan: ' . $e->getMessage());
        }
    }
}
