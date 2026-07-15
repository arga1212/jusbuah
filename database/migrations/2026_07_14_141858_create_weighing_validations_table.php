<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('weighing_validations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sales_closing_id')->constrained('sales_closings');
            $table->foreignId('fruit_id')->constrained('fruits');
            $table->decimal('estimasi_kg', 10, 2);
            $table->decimal('aktual_kg', 10, 2);
            $table->decimal('selisih_kg', 10, 2);
            $table->enum('alasan_selisih', ['buah_busuk', 'salah_input_closing', 'extra_topping', 'lainnya'])->nullable();
            $table->text('catatan_alasan')->nullable();
            $table->enum('status', ['ok', 'perlu_cek']);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('weighing_validations'); }
};
