<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Progress extends Model
{
    use HasFactory;

    protected $table = 'progress'; // Sesuai migration lu
    protected $primaryKey = 'id_progress';
    
    protected $fillable = [
        'id_project',
        'tanggal_update',
        'persentase',
        'keterangan',
        'status_progress'
    ];

    // Opsional: Relasi balik ke Project
    public function project()
    {
        return $this->belongsTo(Project::class, 'id_project', 'id_project');
    }
}