<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('obat', function (Blueprint $table) {
            $table->id();
            $table->string('nama_obat', 120)->index();
            $table->string('kategori', 60)->index();
            $table->unsignedInteger('jumlah_stok')->default(0);
            $table->string('satuan', 30);
            $table->date('tanggal_kadaluarsa')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('obat');
    }
};
