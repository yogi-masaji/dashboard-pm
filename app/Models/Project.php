<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $table = 'p_project';
    protected $primaryKey = 'project_code';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_por_ir',
        'project_name',
        'project_code',
        'perusahaan',
        'legal',
        'pic',
        'pic_ops',
        'pic_it',
        'helpers',
        'bidang_usaha',
        'alamat',
        'target_live_project',
        'sistem_operasional',
        'cashflow',
        'jenis_kerjasama',
        'status_asset',
        'project_category',
        'project_type',
        'model_parkir',
        'status',
        'notes',
        'technology',
        'access_details',
        'created_by_division',
    ];

    protected $casts = [
        'helpers' => 'array',
        'pic_it' => 'array',
        'access_details' => 'array',
    ];

    public function kantongs()
    {
        return $this->hasMany(Kantong::class, 'project_code', 'project_code');
    }
    public function tasks()
    {
        return $this->hasMany(Task::class, 'project_code', 'project_code');
    }
}
