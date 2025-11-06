<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemAsset extends Model
{
    use HasFactory;


    protected $table = 'p_project_assets';


    protected $primaryKey = 'id_asset';


    protected $fillable = [
        'project_code',
        'nama_kantong',
        'nama_item',
        'quantity',
        'jenis_permintaan',
        'bukti_foto',
        'status',
        'submission_version',
        'notes',
        'specification',
        'nomor_por',
        'nomor_ir',
    ];


    public function projectAsset()
    {
        return $this->belongsTo(Project::class, 'project_code', 'project_code');
    }
}
