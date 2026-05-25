<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('subscriptions', function (Blueprint $table) {
        $table->id();
        
        // Menghubungkan ke tabel customers. foreignId() harus sinkron dengan tipe data id di customers.
        // constrained() otomatis mendeteksi nama tabel, onDelete('cascade') artinya kalau customernya dihapus, datanya ikut kehapus.
        $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
        $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
        
        $table->date('start_date'); // Menyimpan tanggal mulai berlangganan
        $table->date('end_date');   // Menyimpan tanggal berakhir
        
        // Ini status unik yang kamu pamerin di dropdown: Active, Trial, Isolir, Dismantle
        $table->enum('status', ['Active', 'Trial', 'Isolir', 'Dismantle'])->default('Trial');
        $table->timestamps();
    });
}
};
