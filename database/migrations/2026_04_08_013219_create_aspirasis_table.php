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
    Schema::create('aspirasis', function (Blueprint $table) {
        $table->id(); // Pengganti id_aspirasi
        // Relasi ke aspirasi yang mana yang ditanggapi
        $table->foreignId('input_aspirasi_id')->constrained('input_aspirasis')->onDelete('cascade');
        
        $table->enum('status', ['Menunggu', 'Proses', 'Selesai'])->default('Menunggu');
        $table->text('feedback')->nullable(); // Saya jadikan 'text' agar admin bisa ngetik panjang
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aspirasis');
    }
};
