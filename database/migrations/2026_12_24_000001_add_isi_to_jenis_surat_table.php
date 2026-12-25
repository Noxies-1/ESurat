<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jenis_surat', function (Blueprint $table) {
            $table->text('isi')->nullable();
            $table->string('klasifikasi', 20)->nullable();
            $table->string('bidang', 10)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('jenis_surat', fn (Blueprint $table) => $table->dropColumn(['isi', 'klasifikasi', 'bidang']));
    }
};
