<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('agenda_kbms')) {
            return;
        }

        Schema::create('agenda_kbms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('absensi_id')->constrained('absensis')->onDelete('cascade');
            $table->foreignId('master_kbm_id')->nullable()->constrained('master_kbms')->nullOnDelete();
            $table->string('materi')->nullable();
            $table->text('catatan')->nullable();

            $table->integer('jml_hadir')->default(0);
            $table->integer('jml_sakit')->default(0);
            $table->integer('jml_izin')->default(0);
            $table->integer('jml_alfa')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agenda_kbms');
    }
};

