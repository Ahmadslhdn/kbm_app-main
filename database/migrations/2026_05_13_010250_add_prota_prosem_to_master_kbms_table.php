<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('master_kbms', 'prota_prosem')) {
            Schema::table('master_kbms', function (Blueprint $table) {
                $table->string('prota_prosem')->after('mata_pelajaran')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('master_kbms', 'prota_prosem')) {
            Schema::table('master_kbms', function (Blueprint $table) {
                $table->dropColumn('prota_prosem');
            });
        }
    }
};
