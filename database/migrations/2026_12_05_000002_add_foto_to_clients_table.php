<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('clients', 'foto')) {
            Schema::table('clients', function (Blueprint $table) {
                $table->string('foto', 255)->nullable()->after('email');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('clients', 'foto')) {
            Schema::table('clients', function (Blueprint $table) {
                $table->dropColumn('foto');
            });
        }
    }
};
