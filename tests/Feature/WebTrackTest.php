<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\Transaction;
use Illuminate\Support\Collection;
use Tests\TestCase;

class WebTrackTest extends TestCase
{
    public function test_root_redirects_to_login(): void
    {
        $response = $this->get('/');
        $response->assertRedirect('/login');
    }

    public function test_login_page_renders(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('WebTrack');
    }

    public function test_protected_dashboards_require_authentication(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/member')->assertRedirect('/login');
        $this->get('/client')->assertRedirect('/login');
    }

    public function test_transaction_display_status_label(): void
    {
        $unpaid = new Transaction(['status_pembayaran' => 'Pending', 'bukti_pembayaran' => null]);
        $this->assertSame('Belum Bayar', $unpaid->displayStatusLabel());

        $pendingVerify = new Transaction(['status_pembayaran' => 'Pending', 'bukti_pembayaran' => 'bukti_transaksi/test.jpg']);
        $this->assertSame('Menunggu Verifikasi', $pendingVerify->displayStatusLabel());

        $paid = new Transaction(['status_pembayaran' => 'Lunas']);
        $this->assertSame('Lunas', $paid->displayStatusLabel());

        $failed = new Transaction(['status_pembayaran' => 'Gagal']);
        $this->assertSame('Gagal', $failed->displayStatusLabel());
    }

    public function test_project_payment_helpers(): void
    {
        $project = new class extends Project {
            public function totalPaidAmount(): float
            {
                return 2500000.0;
            }
        };
        $project->harga = 5000000;

        $this->assertSame(2500000.0, $project->remainingAmount());
        $this->assertSame(50, $project->paymentPercentage());
    }
}
