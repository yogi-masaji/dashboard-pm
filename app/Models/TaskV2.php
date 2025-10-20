<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskV2 extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'tasks_v2';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_task';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'project_code',
        'nama_kantong',
        'tipe_gate',
        'nama_gate',
        'nama',
        'executor',
        'ip',
        'task',
        'bukti_pekerjaan',
        'status',
        'notes',
        'outstanding',
        'start_date',
        'end_date',
    ];

    /**
     * Get the project that this task belongs to.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_code', 'project_code');
    }
    // Di dalam file app/Models/TaskV2.php
    public function histories()
    {
        return $this->hasMany(TaskHistory::class, 'task_v2_id', 'id_task')->orderBy('created_at', 'desc');
    }
}
