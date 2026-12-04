<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    
    protected $table = 'detail_projects';
    protected $primaryKey = 'id_detail';
    
    protected $fillable = [
        'id_project', 
        'id_member', 
        'nama_task', 
        'deskripsi', 
        'deadline', 
        'status_task', 
        'bobot', 
        'prasyarat'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'id_project', 'id_project');
    }

    public function member()
    {
        return $this->belongsTo(TeamMember::class, 'id_member', 'id_member');
    }
}