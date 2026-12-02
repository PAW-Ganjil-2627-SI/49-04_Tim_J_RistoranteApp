<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pegawai')) {
            Schema::create('pegawai', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 100);
                $table->string('kontak', 50);
                $table->enum('posisi', ['Chef', 'Waiter', 'Kasir']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pegawai');
    }
};
