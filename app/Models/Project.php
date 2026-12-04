<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;
    
    protected $table = 'projects';
    
    // INI DIA TAMBAHANNYA: Kasih tau Laravel kalau PK-nya id_project
    protected $primaryKey = 'id_project'; 

    protected $fillable = [
        'id_admin', 
        'id_client', 
        'peran',
        'tanggal_bergabung',
        'nama_project', 
        'deskripsi', 
        'harga',
        'tanggal_mulai', 
        'deadline', 
        'status'
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'id_client', 'id_client');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'id_project', 'id_project');
    }

    public function progressLogs()
    {
        return $this->hasMany(Progress::class, 'id_project', 'id_project');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'id_project', 'id_project');
    }

    /**
     * Calculate weighted project completion percentage from its tasks.
     */
    public function calculateProgressPercentage(): int
    {
        $tasks = $this->tasks()->get();
        if ($tasks->isEmpty()) {
            return 0;
        }

        $totalBobot = 0;
        $bobotTercapai = 0;

        foreach ($tasks as $task) {
            $bobotTask = $task->bobot ?? 10;
            $multiplier = match ($task->status_task) {
                'Done' => 1.0,
                'Review' => 0.8,
                'In Progress' => 0.5,
                'To Do', 'Todo' => 0.0,
                default => 0.0,
            };

            $totalBobot += $bobotTask;
            $bobotTercapai += ($bobotTask * $multiplier);
        }

        if ($totalBobot <= 0) {
            return 0;
        }

        return (int) round(($bobotTercapai / $totalBobot) * 100);
    }

    public function totalPaidAmount(): float
    {
        return (float) $this->transactions()
            ->where('status_pembayaran', 'Lunas')
            ->sum('jumlah_bayar');
    }

    public function remainingAmount(): float
    {
        $harga = (float) ($this->harga ?? 0);
        return max(0.0, $harga - $this->totalPaidAmount());
    }

    public function paymentPercentage(): int
    {
        $harga = (float) ($this->harga ?? 0);
        if ($harga <= 0) {
            return 0;
        }

        return min(100, (int) round(($this->totalPaidAmount() / $harga) * 100));
    }
}