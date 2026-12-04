<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $table = 'transactions';
    protected $primaryKey = 'id_transaction';
    
    protected $fillable = [
        'id_project',
        'id_client',
        'kode_transaksi',
        'tanggal_transaksi',
        'jumlah_bayar',
        'metode_pembayaran',
        'status_pembayaran',
        'bukti_pembayaran',
        'keterangan'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'id_project', 'id_project');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'id_client', 'id_client');
    }

    /**
     * Distinguish unpaid Pending invoices from Pending invoices with uploaded proof.
     */
    public function displayStatusLabel(): string
    {
        if ($this->status_pembayaran === 'Pending') {
            return $this->bukti_pembayaran ? 'Menunggu Verifikasi' : 'Belum Bayar';
        }

        return $this->status_pembayaran;
    }
}