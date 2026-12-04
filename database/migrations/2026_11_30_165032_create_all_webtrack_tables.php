<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. TABEL ADMINS
        Schema::create('admins', function (Blueprint $table) {
            $table->id('id_admin');
            $table->string('nama', 100);
            $table->string('email', 100)->unique();
            $table->string('password', 255);
            $table->string('foto', 255)->nullable();
            $table->timestamps();
        });

        // 2. TABEL CLIENTS
        Schema::create('clients', function (Blueprint $table) {
            $table->id('id_client');
            $table->string('nama_client', 100);
            $table->string('alamat', 255)->nullable();
            $table->string('no_telepon', 20)->nullable();
            $table->string('password', 255)->nullable();
            $table->string('email', 100)->nullable();
            $table->timestamps();
        });

        // 3. TABEL TEAM_MEMBERS
        Schema::create('team_members', function (Blueprint $table) {
            $table->id('id_member');
            $table->string('nama_member', 100);
            $table->string('email', 100)->unique();
            $table->string('password', 255);
            $table->string('foto', 255)->nullable();
            $table->string('status', 50);
            $table->string('posisi', 100);
            $table->timestamps();
        });

        // 4. TABEL SKILLS
        Schema::create('skills', function (Blueprint $table) {
            $table->id('id_skill');
            $table->unsignedBigInteger('id_member')->nullable();
            $table->string('nama_skill', 100);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
            
            $table->foreign('id_member')->references('id_member')->on('team_members')->onDelete('cascade');
        });

        // 5. TABEL PROJECTS
        Schema::create('projects', function (Blueprint $table) {
            $table->id('id_project');
            $table->unsignedBigInteger('id_admin');
            $table->unsignedBigInteger('id_client');
            $table->string('peran', 50)->nullable(); // Tambahan dari dosen
            $table->date('tanggal_bergabung')->nullable(); // Tambahan dari dosen
            $table->string('nama_project', 150);
            $table->text('deskripsi')->nullable();
            $table->date('tanggal_mulai')->nullable();
            $table->date('deadline')->nullable();
            $table->string('status', 50);
            $table->timestamps();
            
            $table->foreign('id_admin')->references('id_admin')->on('admins')->onDelete('cascade');
            $table->foreign('id_client')->references('id_client')->on('clients')->onDelete('cascade');
        });

        // 6. TABEL DETAIL_PROJECTS (Tugas)
        Schema::create('detail_projects', function (Blueprint $table) {
            $table->id('id_detail'); // PK id_detail
            $table->unsignedBigInteger('id_project');
            $table->unsignedBigInteger('id_member');
            $table->string('nama_task', 150);
            $table->text('deskripsi')->nullable();
            $table->string('status_task', 50); // Sesuai ERD: status_task
            $table->decimal('bobot', 5, 2)->nullable();
            $table->date('deadline')->nullable();
            $table->string('prasyarat', 255)->nullable();
            $table->timestamps();
            
            $table->foreign('id_project')->references('id_project')->on('projects')->onDelete('cascade');
            $table->foreign('id_member')->references('id_member')->on('team_members')->onDelete('cascade');
        });

        // 7. TABEL PROGRESS
        Schema::create('progress', function (Blueprint $table) {
            $table->id('id_progress');
            $table->unsignedBigInteger('id_project');
            $table->date('tanggal_update');
            $table->decimal('persentase', 5, 2);
            $table->text('keterangan')->nullable();
            $table->string('status_progress', 50)->default('Draft'); // Sesuai ERD: status_progress
            $table->timestamps();
            
            $table->foreign('id_project')->references('id_project')->on('projects')->onDelete('cascade');
        });
                // 8. TABEL TRANSACTIONS (BARU)
        Schema::create('transactions', function (Blueprint $table) {
            $table->id('id_transaction');
            $table->unsignedBigInteger('id_project');
            $table->unsignedBigInteger('id_client');
            
            $table->string('kode_transaksi', 50)->unique(); // Contoh: INV-20231201-001
            $table->date('tanggal_transaksi');
            $table->decimal('jumlah_bayar', 15, 2);
            $table->string('metode_pembayaran', 50)->nullable(); // Transfer, Cash, dll
            $table->string('status_pembayaran', 50)->default('Pending'); // Pending, Lunas, Gagal
            $table->string('bukti_pembayaran', 255)->nullable(); // Path foto bukti transfer
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            $table->foreign('id_project')->references('id_project')->on('projects')->onDelete('cascade');
            $table->foreign('id_client')->references('id_client')->on('clients')->onDelete('cascade');
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('progress');
        Schema::dropIfExists('detail_projects');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('skills');
        Schema::dropIfExists('team_members');
        Schema::dropIfExists('clients');
        Schema::dropIfExists('admins');
    }
};