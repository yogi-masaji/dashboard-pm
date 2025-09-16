<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KanbanController extends Controller
{
    public function KanbanView()
    {
        return view('Kanban.kanban');
    }
}
