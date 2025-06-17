<?php

namespace App\Http\Controllers;

use App\Models\Kantong;
use App\Models\Project;
use Illuminate\Http\Request;

class KantongController extends Controller
{

    public function showCurrentProject($project_code)
    {

        Project::where('project_code', $project_code)->firstOrFail();


        return view('addkantong', compact('project_code'));
    }


    public function newKantong(Request $request, $project_code)
    {
        $request->validate([

            'project_code' => 'required|exists:p_project,project_code',
            'nama_kantong.*' => 'required|string|max:255',
        ]);

        $kantongNames = [];
        foreach ($request->nama_kantong as $nama_kantong) {
            $kantong = Kantong::create([

                'project_code' => $project_code,
                'nama_kantong' => $nama_kantong,
            ]);
            $kantongNames[] = $kantong->nama_kantong;
        }


        session(['kantong_names' => $kantongNames]);

        return redirect()->route('addaccess', ['project_code' => $project_code]);
    }
}
