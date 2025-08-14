<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambahkan foreign key di penggunas
        Schema::table('penggunas', function (Blueprint $table) {
            $table->foreign('id_sensor')->references('id')->on('sensors')->onDelete('cascade');
        });

        // Tambahkan foreign key di sensors
        Schema::table('sensors', function (Blueprint $table) {
            $table->foreign('id_pengguna')->references('id_pengguna')->on('penggunas')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('penggunas', function (Blueprint $table) {
            $table->dropForeign(['id_sensor']);
        });

        Schema::table('sensors', function (Blueprint $table) {
            $table->dropForeign(['id_pengguna']);
        });
    }
};
