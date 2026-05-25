<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('services', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Contoh: "Service A"
        // decimal(12,2) artinya bisa nampung angka sampai ratusan milyar dengan 2 angka di belakang koma (cocok buat Rupiah)
        $table->decimal('price', 12, 2); 
        $table->text('description')->nullable(); // nullable artinya boleh dikosongin pas input modal
        $table->enum('status', ['Active', 'Inactive'])->default('Active');
        $table->timestamps();
    });
}
};
