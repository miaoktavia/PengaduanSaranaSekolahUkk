<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('users', function (Blueprint $table) {
        $table->id(); // ID bawaan Laravel
        // Kita jadikan NIS sebagai login. Jika admin, NIS bisa diisi sembarang angka unik (misal: 1111)
        $table->string('nis')->unique(); 
        $table->string('password');
        // Kolom tambahan untuk siswa (admin bisa dikosongkan/null)
        $table->string('kelas')->nullable(); 
        // Penentu dia admin atau siswa
        $table->enum('role', ['admin', 'siswa'])->default('siswa'); 
        $table->rememberToken();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
