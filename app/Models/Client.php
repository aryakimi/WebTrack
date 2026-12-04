<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // Ubah dari Model
use Illuminate\Notifications\Notifiable;

class Client extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'clients';
    protected $primaryKey = 'id_client';

    protected $fillable = [
        'nama_client',
        'alamat',
        'no_telepon',
        'email',
        'foto',
        'password', 
    ];

    protected $hidden = [
        'password',
    ];

    // Relasi ke transaksi
    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'id_client', 'id_client');
    }

    // Relasi ke project
    public function projects()
    {
        return $this->hasMany(Project::class, 'id_client', 'id_client');
    }
}