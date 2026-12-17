<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * When the riwayat row was made, so pending (`tertunda`) rows can be counted per day. Existing rows take their
     * `dicek_pada`; old pending rows have no known date and stay null.
     */
    public function up(): void
    {
        Schema::table('riwayat_pengecekan', function (Blueprint $table) {
            $table->timestamp('dibuat_pada')->nullable()->useCurrent()->index();
        });

        DB::table('riwayat_pengecekan')->update(['dibuat_pada' => DB::raw('dicek_pada')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('riwayat_pengecekan', function (Blueprint $table) {
            $table->dropColumn('dibuat_pada');
        });
    }
};
