<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_v2_id',
        'executor',
        'status',
        'notes',
        'outstanding',
    ];


    public function taskV2()
    {
        return $this->belongsTo(TaskV2::class, 'task_v2_id', 'id_task');
    }
}
