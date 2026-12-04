<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Project;
use App\Models\Client;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class TransactionController extends Controller
{
    // Tampilkan semua transaksi (Untuk Admin)
    public function index()
    {
        // Urutkan dari yang terbaru
        $transactions = Transaction::with(['project.tasks', 'project.transactions', 'client'])->latest()->get();
        $projects = Project::with(['client', 'tasks', 'transactions'])->get();

        foreach ($projects as $proj) {
            $proj->progress = $proj->calculateProgressPercentage();
            $proj->total_lunas = $proj->totalPaidAmount();
            $proj->sisa_tagihan = $proj->remainingAmount();
            $proj->payment_percent = $proj->paymentPercentage();
        }

        // Hitung statistik billing
        $totalPendapatan = Transaction::where('status_pembayaran', 'Lunas')->sum('jumlah_bayar');
        $menungguVerifikasi = Transaction::where('status_pembayaran', 'Pending')
            ->whereNotNull('bukti_pembayaran')
            ->count();
        $belumDibayar = Transaction::where('status_pembayaran', 'Pending')
            ->whereNull('bukti_pembayaran')
            ->count();

        return view('admin.transactions', compact(
            'transactions',
            'totalPendapatan',
            'menungguVerifikasi',
            'belumDibayar',
            'projects'
        ));
    }

    // Simpan transaksi baru
    public function store(Request $request)
    {
        $request->validate([
            'id_project' => 'required|exists:projects,id_project',
            'jumlah_bayar' => 'required|numeric|min:0',
            'tanggal_transaksi' => 'required|date',
            'metode_pembayaran' => 'required|string',
            'status_pembayaran' => 'required|in:Pending,Lunas,Gagal',
            'bukti_pembayaran' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $project = Project::findOrFail($request->id_project);

        // Generate Kode Transaksi Otomatis yang dijamin unik
        $dateCode = Carbon::now()->format('Ymd');
        $seq = Transaction::whereDate('created_at', Carbon::today())->count() + 1;
        do {
            $kodeTransaksi = 'INV-' . $dateCode . '-' . str_pad($seq, 3, '0', STR_PAD_LEFT);
            $seq++;
        } while (Transaction::where('kode_transaksi', $kodeTransaksi)->exists());

        $data = [
            'id_project' => $request->id_project,
            'id_client' => $project->id_client, // Ambil id_client dari project
            'kode_transaksi' => $kodeTransaksi,
            'tanggal_transaksi' => $request->tanggal_transaksi,
            'jumlah_bayar' => $request->jumlah_bayar,
            'metode_pembayaran' => $request->metode_pembayaran,
            'status_pembayaran' => $request->status_pembayaran,
            'keterangan' => $request->keterangan,
        ];

        // Handle Upload Bukti
        if ($request->hasFile('bukti_pembayaran')) {
            $path = $request->file('bukti_pembayaran')->store('bukti_transaksi', 'public');
            $data['bukti_pembayaran'] = $path;
        }

        Transaction::create($data);

        return redirect()->back()->with('success', 'Transaksi berhasil ditambahkan!');
    }

    // Update Invoice (Edit data invoice)
    public function update(Request $request, $id)
    {
        $request->validate([
            'id_project' => 'required|exists:projects,id_project',
            'jumlah_bayar' => 'required|numeric|min:0',
            'tanggal_transaksi' => 'required|date',
            'metode_pembayaran' => 'required|string',
            'status_pembayaran' => 'required|in:Pending,Lunas,Gagal',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $transaction = Transaction::findOrFail($id);
        $project = Project::findOrFail($request->id_project);

        $transaction->id_project = $request->id_project;
        $transaction->id_client = $project->id_client;
        $transaction->tanggal_transaksi = $request->tanggal_transaksi;
        $transaction->jumlah_bayar = $request->jumlah_bayar;
        $transaction->metode_pembayaran = $request->metode_pembayaran;
        $transaction->status_pembayaran = $request->status_pembayaran;
        $transaction->keterangan = $request->keterangan;
        $transaction->save();

        return redirect()->back()->with('success', 'Invoice berhasil diperbarui!');
    }

    // Hapus Invoice
    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id);

        if ($transaction->bukti_pembayaran && Storage::disk('public')->exists($transaction->bukti_pembayaran)) {
            Storage::disk('public')->delete($transaction->bukti_pembayaran);
        }

        $transaction->delete();

        return redirect()->back()->with('success', 'Invoice berhasil dihapus!');
    }

    // Update Status Pembayaran (Misal dari Pending jadi Lunas)
    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status_pembayaran' => 'required|in:Pending,Lunas,Gagal']);
        
        $transaction = Transaction::findOrFail($id);
        $transaction->status_pembayaran = $request->status_pembayaran;
        $transaction->save();

        return redirect()->back()->with('success', 'Status pembayaran berhasil diupdate!');
    }

    // Halaman Cetak Invoice (Admin)
    public function invoice($id)
    {
        $transaction = Transaction::with(['project.tasks', 'project.transactions', 'client'])->findOrFail($id);
        $backUrl = route('admin.transactions');

        return view('invoice', compact('transaction', 'backUrl'));
    }

    // Halaman Cetak Struk Pembayaran (Admin)
    public function receipt($id)
    {
        $transaction = Transaction::with(['project.tasks', 'project.transactions', 'client'])->findOrFail($id);
        $backUrl = route('admin.transactions');

        return view('receipt', compact('transaction', 'backUrl'));
    }
}