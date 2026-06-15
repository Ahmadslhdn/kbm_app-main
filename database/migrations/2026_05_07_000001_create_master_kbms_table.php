<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_kbms', function (Blueprint $table) {
            $table->id();
            $table->string('mata_pelajaran');
            $table->text('capaian_pembelajaran');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_kbms');
    }
};