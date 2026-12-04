<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;

    protected $table = 'skills';
    protected $primaryKey = 'id_skill';

    protected $fillable = [
        'id_member',
        'nama_skill',
        'deskripsi',
    ];

    public function member()
    {
        return $this->belongsTo(TeamMember::class, 'id_member', 'id_member');
    }
}
