<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AccessKantong;
use App\Models\Project;

class AccessController extends Controller
{

    public function showAccessForm($project_code)
    {

        Project::where('project_code', $project_code)->firstOrFail();


        $kantongNames = session('kantong_names', []);


        if (empty($kantongNames)) {
            $kantongNames = \App\Models\Kantong::where('project_code', $project_code)->pluck('nama_kantong')->toArray();
        }

        return view('addacc', [
            'project_code' => $project_code,
            'kantongNames' => $kantongNames,
        ]);
    }


    public function newAcc(Request $request, $project_code)
    {


        foreach ($request->kantong as $kantong) {
            if (isset($kantong['access'])) {
                foreach ($kantong['access'] as $access) {
                    AccessKantong::create([

                        'project_code' => $project_code,
                        'nama_kantong' => $kantong['nama'],
                        'jenis_kendaraan' => $access['jenis'],
                        'entry_access' => $access['entry'],
                        'exit_access' => $access['exit'],
                    ]);
                }
            }
        }


        session()->forget('kantong_names');

        return redirect()->route('additem', ['project_code' => $project_code]);
    }
}
