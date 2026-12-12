<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notifikasi', function (Blueprint $table) {
            $table->text('terjemahan')->nullable()->after('tautan');
        });

        Schema::table('log_perubahan', function (Blueprint $table) {
            $table->text('terjemahan')->nullable()->after('ringkasan');
        });
    }

    public function down(): void
    {
        Schema::table('notifikasi', function (Blueprint $table) {
            $table->dropColumn('terjemahan');
        });

        Schema::table('log_perubahan', function (Blueprint $table) {
            $table->dropColumn('terjemahan');
        });
    }
};
