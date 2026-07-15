<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('shipment_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained('shipments');
            $table->foreignId('fruit_id')->constrained('fruits');
            $table->decimal('jumlah_kg', 10, 2);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('shipment_details'); }
};
