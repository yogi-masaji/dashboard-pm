<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use Illuminate\Support\Facades\Redirect;
use App\Models\Kantong; // Pastikan model Kantong di-import
use App\Models\AccessKantong; // Pastikan model AccessKantong di-import
use App\Models\TaskV2; // Mengganti Task dengan TaskV2
use App\Models\ItemEntry;
use App\Models\ItemExit;
use App\Models\ItemAdmin;
// use App\Models\ItemRambu; // Dihapus
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule; // Import Rule

class ProjectController extends Controller
{

    public function newProject(Request $request)
    {
        $request->validate([
            'project_name' => 'required|string|max:255',
            'project_code' => 'required|string|max:255|unique:p_project,project_code', // Pastikan project_code unik
            'perusahaan' => 'nullable|string|max:255',
            'legal' => 'nullable|string|max:255',
            'pic' => 'nullable|string|max:255',
            'pic_ops' => 'nullable|string|max:255',
            'pic_it' => 'nullable|string|max:255',
            'bidang_usaha' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'targetliveproject' => 'nullable|date',
            'sistem_operasional' => 'nullable|string|max:255',
            'cashflow' => 'nullable|string|max:255',
            'jenis_kerjasama' => 'nullable|string|max:255',
            'status_asset' => 'nullable|string|max:255',
            'project_category' => 'nullable|string|max:255',
            'model_parkir' => 'nullable|string|max:255',
        ]);

        $project = Project::create([
            'project_name' => $request->project_name,
            'project_code' => $request->project_code,
            'perusahaan' => $request->perusahaan,
            'legal' => $request->legal,
            'pic' => $request->pic,
            'pic_ops' => $request->pic_ops,
            'pic_it' => $request->pic_it,
            'bidang_usaha' => $request->bidang_usaha,
            'alamat' => $request->alamat,
            'target_live_project' => $request->targetliveproject,
            'sistem_operasional' => $request->sistem_operasional,
            'cashflow' => $request->cashflow,
            'jenis_kerjasama' => $request->jenis_kerjasama,
            'status_asset' => $request->status_asset,
            'project_category' => $request->project_category,
            'model_parkir' => $request->model_parkir,
            'status' => 'New Project',
        ]);

        // [FIXED] Create a default kantong to satisfy foreign key constraints
        Kantong::create([
            'project_code' => $project->project_code,
            'nama_kantong' => 'Default', // Nama kantong default
        ]);

        // [NEW] Create a default access for the default kantong to ensure all constraints are met
        AccessKantong::create([
            'project_code' => $project->project_code,
            'nama_kantong' => 'Default',
            'jenis_kendaraan' => 'Car', // Nilai default
            'entry_access' => 1,         // Nilai default
            'exit_access' => 1,          // Nilai default
        ]);


        // Redirect directly to add item page
        return redirect()->route('additem', ['project_code' => $project->project_code]);
    }

    public function displayProjects(Request $request)
    {
        // Ambil semua project. Pencarian dan paginasi akan ditangani oleh DataTables di frontend.
        $projects = Project::all();
        return view('projects', compact('projects'));
    }

    // START: Method baru untuk edit
    public function edit($project_code)
    {
        $project = Project::where('project_code', $project_code)->firstOrFail();
        return view('editproject', compact('project'));
    }
    // END: Method baru untuk edit

    // START: Method baru untuk update
    public function update(Request $request, $project_code)
    {
        $project = Project::where('project_code', $project_code)->firstOrFail();

        $request->validate([
            'project_name' => 'required|string|max:255',
            // project_code tidak divalidasi karena readonly
            'perusahaan' => 'nullable|string|max:255',
            'legal' => 'nullable|string|max:255',
            'pic' => 'nullable|string|max:255',
            'pic_ops' => 'nullable|string|max:255',
            'pic_it' => 'nullable|string|max:255',
            'bidang_usaha' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'targetliveproject' => 'nullable|date',
            'sistem_operasional' => 'nullable|string|max:255',
            'cashflow' => 'nullable|string|max:255',
            'jenis_kerjasama' => 'nullable|string|max:255',
            'status_asset' => 'nullable|string|max:255',
            'project_category' => 'nullable|string|max:255',
            'model_parkir' => 'nullable|string|max:255',
        ]);

        $project->update([
            'project_name' => $request->project_name,
            'perusahaan' => $request->perusahaan,
            'legal' => $request->legal,
            'pic' => $request->pic,
            'pic_ops' => $request->pic_ops,
            'pic_it' => $request->pic_it,
            'bidang_usaha' => $request->bidang_usaha,
            'alamat' => $request->alamat,
            'target_live_project' => $request->targetliveproject,
            'sistem_operasional' => $request->sistem_operasional,
            'cashflow' => $request->cashflow,
            'jenis_kerjasama' => $request->jenis_kerjasama,
            'status_asset' => $request->status_asset,
            'project_category' => $request->project_category,
            'model_parkir' => $request->model_parkir,
        ]);

        return redirect()->route('projects')->with('success', 'Project has been updated successfully.');
    }
    // END: Method baru untuk update

    public function Index()
    {

        $projects = Project::all();
        // [UPDATED] Menggunakan TaskV2 untuk mengambil data tugas
        $tasks = TaskV2::whereIn('project_code', $projects->pluck('project_code'))->get();

        foreach ($projects as $p) {
            $TasksProject = $tasks->where('project_code', $p->project_code);
            $countTasksProject = $TasksProject->count();
            // [UPDATED] Menyesuaikan status "selesai" dengan yang ada di TaskV2
            $countFinishedTasksProject = $TasksProject->whereIn('status', ['Aktif', 'Tidak Pakai'])->count();
            $totalprogress = $countTasksProject > 0 ? ($countFinishedTasksProject / $countTasksProject) * 100 : 0;

            $newDate = $p->created_at->addDays(7);
            $today = now();

            if ($countTasksProject > 0 && $totalprogress == 100) {
                $p->status = 'Finished';
            } else {
                if ($today <= $newDate) {
                    $p->status = 'New Project';
                } else {
                    $p->status = 'On-going';
                }
            }

            $p->save();
        }

        // === Data lain untuk view ===
        $kantongs = Kantong::all();
        $accessData = AccessKantong::all();

        $itemEntries = ItemEntry::whereIn('project_code', $projects->pluck('project_code'))->get();
        $itemExits = ItemExit::whereIn('project_code', $projects->pluck('project_code'))->get();
        $itemAdmins = ItemAdmin::whereIn('project_code', $projects->pluck('project_code'))->get();
        // $itemRambus = ItemRambu::whereIn('project_code', $projects->pluck('project_code'))->get(); // Dihapus

        $ongoingProjects = Project::whereIn('status', ['On-going', 'New Project'])->get();

        $countMall = $projects->where('bidang_usaha', 'Mall')->whereIn('status', ['On-going', 'New Project'])->count();
        $countOffice = $projects->where('bidang_usaha', 'Office')->whereIn('status', ['On-going', 'New Project'])->count();
        $countPelabuhan = $projects->where('bidang_usaha', 'Pelabuhan')->whereIn('status', ['On-going', 'New Project'])->count();
        $countRetail = $projects->where('bidang_usaha', 'Retail')->whereIn('status', ['On-going', 'New Project'])->count();
        $countBandara = $projects->where('bidang_usaha', 'Bandara')->whereIn('status', ['On-going', 'New Project'])->count();
        $countOthers = $projects->whereNotIn('bidang_usaha', ['Mall', 'Office', 'Pelabuhan', 'Retail', 'Bandara'])
            ->whereIn('status', ['On-going', 'New Project'])->count();

        $finishedProject = $projects->where('status', 'Finished')->count();
        $ongoingProject = $projects->where('status', 'On-going')->count();
        $newProject = $projects->where('status', 'New Project')->count();
        $totalProject = $projects->count();

        $totalUnfinishedTasks = 0;
        $currentTime = Carbon::now()->format('H:i:s');
        $currentDate = Carbon::now()->format('d M Y');

        foreach ($ongoingProjects as $p) {
            $TasksProject = $tasks->where('project_code', $p->project_code);
            $p->countTasksProject = $TasksProject->count();
            // [UPDATED] Menyesuaikan status "selesai" dengan yang ada di TaskV2
            $p->countFinishedTasksProject = $TasksProject->whereIn('status', ['Aktif', 'Tidak Pakai'])->count();
            $p->totalprogress = $p->countTasksProject > 0 ? ($p->countFinishedTasksProject / $p->countTasksProject) * 100 : 0;

            $p->countitemEntries = $itemEntries->where('project_code', $p->project_code)->count();
            $p->countitemExits = $itemExits->where('project_code', $p->project_code)->count();
            $p->countitemAdmins = $itemAdmins->where('project_code', $p->project_code)->count();
            // $p->countitemRambus = $itemRambus->where('project_code', $p->project_code)->count(); // Dihapus

            $p->totalItemCount = $p->countitemEntries + $p->countitemExits + $p->countitemAdmins; // Dihapus: + $p->countitemRambus

            $p->countitemEntriesSesuai = $itemEntries->where('project_code', $p->project_code)->where('status', 'Sesuai')->count();
            $p->countitemExitsSesuai = $itemExits->where('project_code', $p->project_code)->where('status', 'Sesuai')->count();
            $p->countitemAdminsSesuai = $itemAdmins->where('project_code', $p->project_code)->where('status', 'Sesuai')->count();
            // $p->countitemRambusSesuai = $itemRambus->where('project_code', $p->project_code)->where('status', 'Sesuai')->count(); // Dihapus

            $p->totalItemCountSesuai = $p->countitemEntriesSesuai + $p->countitemExitsSesuai + $p->countitemAdminsSesuai; // Dihapus: + $p->countitemRambusSesuai

            $p->totalprogresItem = $p->totalItemCount > 0 ? ($p->totalItemCountSesuai / $p->totalItemCount) * 100 : 0;
        }

        return view('home', compact(
            'projects',
            'kantongs',
            'accessData',
            'tasks',
            'finishedProject',
            'ongoingProject',
            'newProject',
            'currentDate',
            'currentTime',
            'countMall',
            'countOffice',
            'countPelabuhan',
            'countRetail',
            'countBandara',
            'countOthers',
            'totalProject',
            'ongoingProjects',
            'itemEntries',
            'itemExits',
            'itemAdmins',
            // 'itemRambus', // Dihapus
        ));
    }



    public function checkAndUpdateStatus()
    {
        $projects = Project::all();
        // [UPDATED] Menggunakan TaskV2 untuk mengambil data tugas
        $tasks = TaskV2::whereIn('project_code', $projects->pluck('project_code'))->get();

        $data = [];

        foreach ($projects as $p) {
            $TasksProject = $tasks->where('project_code', $p->project_code);
            $countTasksProject = $TasksProject->count();
            // [UPDATED] Menyesuaikan status "selesai" dengan yang ada di TaskV2
            $countFinishedTasksProject = $TasksProject->whereIn('status', ['Aktif', 'Tidak Pakai'])->count();
            $totalprogress = $countTasksProject > 0 ? ($countFinishedTasksProject / $countTasksProject) * 100 : 0;

            $newDate = $p->created_at->addDays(7);
            $today = now();

            if ($countTasksProject > 0 && $totalprogress == 100) {
                $p->status = 'Finished';
            } else {
                if ($today <= $newDate) {
                    $p->status = 'New Project';
                } else {
                    $p->status = 'On-going';
                }
            }

            $p->save();

            $data[] = [
                'project_code' => $p->project_code,
                'countTasksProject' => $countTasksProject,
                'countFinishedTasksProject' => $countFinishedTasksProject,
                'totalprogress' => $totalprogress,
                'status_before' => $p->getOriginal('status'),
                'status_after' => $p->status,
                'Date baru' => $newDate,
            ];
        }



        return response()->json(['message' => 'Statuses updated successfully.', 'data' => $data]);
    }

    public function destroy($project_code)
    {
        // Pastikan hanya Admin atau Manajer yang bisa menghapus
        if (!auth()->check() || !in_array(auth()->user()->role, ['Admin', 'Manajer'])) {
            return redirect()->route('projects')->with('error', 'You are not authorized to delete this project.');
        }

        $project = Project::where('project_code', $project_code)->first();

        if (!$project) {
            return redirect()->route('projects')->with('error', 'Project not found.');
        }

        $project->delete();

        return redirect()->route('projects')->with('success', 'Project has been deleted successfully.');
    }
}
