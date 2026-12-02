<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('mejas')) {
            Schema::create('mejas', function (Blueprint $table) {
                $table->id();
                $table->string('nomor_meja', 10);
                $table->unsignedInteger('kapasitas');
                $table->enum('zonasi', ['Indoor', 'VIP']);
                $table->enum('status', ['Tersedia', 'Terisi', 'Maintenance'])->default('Tersedia');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('mejas');
    }
};
