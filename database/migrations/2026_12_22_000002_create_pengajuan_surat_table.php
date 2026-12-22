<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_surat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penduduk_id')->constrained('penduduk')->restrictOnDelete();
            $table->foreignId('jenis_surat_id')->constrained('jenis_surat')->restrictOnDelete();
            $table->foreignId('dibuat_oleh')->constrained('users')->restrictOnDelete();
            $table->text('keperluan');
            $table->json('data_tambahan')->nullable(); // mis. nama usaha untuk SKU
            $table->enum('status', ['menunggu_rt_rw', 'menunggu_operator', 'menunggu_sekdes', 'menunggu_kades', 'selesai', 'ditolak'])
                ->default('menunggu_operator')->index();
            $table->string('nomor_surat')->nullable()->unique();
            $table->date('tanggal_surat')->nullable();
            $table->string('file_pdf')->nullable();
            $table->uuid('token_verifikasi')->nullable()->unique(); // isi QR
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_surat');
    }
};
