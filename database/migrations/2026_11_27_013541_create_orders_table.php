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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('whatsapp_number', 20);
            $table->integer('total_price');
            $table->enum('service_type', ['cuci_kering', 'cuci_setrika', 'setrika']);
            $table->enum('status', ['Antrean', 'Proses', 'Selesai'])->default('Antrean');
            $table->date('pickup_date')->nullable();
            $table->enum('payment_status', ['Belum Lunas', 'Sudah Lunas'])->default('Belum Lunas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
