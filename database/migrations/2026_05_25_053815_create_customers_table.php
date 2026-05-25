<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
 public function up(): void
{
    Schema::create('customers', function (Blueprint $table) {
        $table->id(); // Ini primary key di database (bigint auto-increment)
        $table->string('customer_id_number')->unique(); // Menampung "021423457" yang unik di screenshot kamu
        $table->string('name');
        $table->string('email')->unique();
        $table->string('address');
        // Menggunakan ENUM karena status customer di UI kamu cuma ada Active dan Inactive
        $table->enum('status', ['Active', 'Inactive'])->default('Active');
        $table->timestamps(); // Otomatis bikin kolom created_at dan updated_at
    });
}
};
