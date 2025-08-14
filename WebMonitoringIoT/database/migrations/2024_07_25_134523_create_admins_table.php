<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->bigIncrements('id'); // Primary key auto-increment
            $table->string('nama_depan', 100);
            $table->string('nama_belakang', 100);
            $table->string('no_telp', 100);
            $table->string('username', 100)->unique(); // Menambahkan unique index
            $table->string('password', 255); // Menambahkan panjang lebih besar
            $table->timestamps(); // Menambahkan created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
