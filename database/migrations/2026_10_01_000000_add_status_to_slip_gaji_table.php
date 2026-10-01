<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('slip_gaji', function (Blueprint $table) {
            $table->enum('status', ['draft', 'approved'])->default('draft')->after('waktu_kirim');
        });
    }

    public function down(): void
    {
        Schema::table('slip_gaji', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
