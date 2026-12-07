<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionController; // <-- TAMBAHKAN IMPORT INI
use App\Http\Controllers\ClientController;      // <-- IMPORT BUAT CLIENT
use Illuminate\Support\Facades\Route;

// ==========================================
// RUTE LOGIN & LOGOUT (ADMIN & MEMBER)
// ==========================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout']);

Route::get('/', function () {
    return redirect('/login');
});

// ==========================================
// RUTE LOGIN & LOGOUT CLIENT (BARU)
// ==========================================

Route::post('/client/logout', [AuthController::class, 'logoutClient'])->name('client.logout');


// ==========================================
// RUTE KHUSUS ADMIN
// ==========================================
Route::middleware(['auth:admin'])->group(function () {
    Route::get('/admin', [ProjectController::class, 'dashboard'])->name('admin.dashboard');
    
    // Proyek
    Route::get('/admin/projects', [ProjectController::class, 'indexProject'])->name('admin.projects');
    Route::post('/admin/projects/store', [ProjectController::class, 'storeProject'])->name('admin.projects.store');
    Route::delete('/admin/projects/{id_project}', [ProjectController::class, 'destroyProject'])->name('admin.projects.destroy');
    Route::put('/admin/projects/{id_project}', [ProjectController::class, 'updateProject'])->name('admin.projects.update');

    // Tugas
    Route::get('/admin/tasks', [ProjectController::class, 'indexTask'])->name('admin.tasks');
    Route::post('/admin/tasks/store', [ProjectController::class, 'storeTask'])->name('admin.tasks.store');
    Route::get('/admin/all-tasks', [ProjectController::class, 'allTasks'])->name('admin.all-tasks');
    Route::put('/admin/tasks/{id}', [ProjectController::class, 'updateTask'])->name('admin.tasks.update');
    Route::delete('/admin/tasks/{id}', [ProjectController::class, 'destroyTask'])->name('admin.tasks.destroy');
    
    // Tim
    Route::get('/admin/team', [ProjectController::class, 'indexTeam'])->name('admin.team');
    Route::post('/admin/team/store', [ProjectController::class, 'storeTeamMember'])->name('admin.team.store');
    Route::put('/admin/team/{id_member}', [ProjectController::class, 'updateTeamMember'])->name('admin.team.update');
    Route::delete('/admin/team/{id_member}', [ProjectController::class, 'destroyTeamMember'])->name('admin.team.destroy');

    // Edit Profil Admin
    Route::get('/admin/profile', [ProjectController::class, 'editProfile'])->name('admin.profile');
    Route::post('/admin/profile/update', [ProjectController::class, 'updateProfile'])->name('admin.profile.update');

    // Client
    Route::get('/admin/clients', [ProjectController::class, 'indexClient'])->name('admin.clients');
    Route::put('/admin/clients/{id_client}', [ProjectController::class, 'updateClient'])->name('admin.clients.update');
    Route::delete('/admin/clients/{id_client}', [ProjectController::class, 'destroyClient'])->name('admin.clients.destroy');

    // Laporan
    Route::get('/admin/reports', [ProjectController::class, 'indexReport'])->name('admin.reports');

    // Transaksi (Billing)
    Route::get('/admin/transactions', [TransactionController::class, 'index'])->name('admin.transactions');
    Route::post('/admin/transactions/store', [TransactionController::class, 'store'])->name('admin.transactions.store');
    Route::put('/admin/transactions/{id}', [TransactionController::class, 'update'])->name('admin.transactions.update');
    Route::delete('/admin/transactions/{id}', [TransactionController::class, 'destroy'])->name('admin.transactions.destroy');
    Route::post('/admin/transactions/update-status/{id}', [TransactionController::class, 'updateStatus'])->name('admin.transactions.update-status');
    Route::get('/admin/transactions/{id}/invoice', [TransactionController::class, 'invoice'])->name('admin.transactions.invoice');
    Route::get('/admin/transactions/{id}/receipt', [TransactionController::class, 'receipt'])->name('admin.transactions.receipt');
});

// ==========================================
// RUTE KHUSUS MEMBER
// ==========================================
Route::middleware(['auth:member'])->group(function () {
    Route::get('/member', [ProjectController::class, 'memberTasks'])->name('member.dashboard');
    Route::post('/member/tasks/update/{id}', [ProjectController::class, 'updateTaskStatus'])->name('member.tasks.update');
    Route::post('/member/tasks/update-kanban/{id}', [ProjectController::class, 'updateKanbanStatus'])->name('member.tasks.kanban');
    Route::get('/member/projects', [ProjectController::class, 'memberProjects'])->name('member.projects');
    Route::get('/member/team', [ProjectController::class, 'memberTeam'])->name('member.team');
    Route::get('/member/profile', [ProjectController::class, 'editProfile'])->name('member.profile');
    Route::post('/member/profile/update', [ProjectController::class, 'updateProfile'])->name('member.profile.update');
    Route::get('/member/calendar', [ProjectController::class, 'memberCalendar'])->name('member.calendar');
    Route::get('/member/performance', [ProjectController::class, 'memberPerformance'])->name('member.performance');
});

// ==========================================
// RUTE KHUSUS CLIENT (BARU)
// ==========================================
Route::middleware(['auth:client'])->group(function () {
    // Dashboard Client
    Route::get('/client', [ClientController::class, 'dashboard'])->name('client.dashboard');
    
    // Detail Proyek & Progress
    Route::get('/client/project/{id}', [ClientController::class, 'showProject'])->name('client.project.detail');
    
    // Tagihan & Upload Bukti Transfer
    Route::get('/client/invoices', [ClientController::class, 'invoices'])->name('client.invoices');
    Route::post('/client/invoices/upload/{id}', [ClientController::class, 'uploadBukti'])->name('client.invoices.upload');
    Route::get('/client/invoices/{id}/print', [ClientController::class, 'printInvoice'])->name('client.invoices.print');
    Route::get('/client/invoices/{id}/receipt', [ClientController::class, 'printReceipt'])->name('client.invoices.receipt');

    // Edit Profil Client
    Route::get('/client/profile', [ClientController::class, 'editProfile'])->name('client.profile');
    Route::post('/client/profile/update', [ClientController::class, 'updateProfile'])->name('client.profile.update');

    // Bantuan / Kontak Admin
    Route::get('/client/help', [ClientController::class, 'help'])->name('client.help');
});