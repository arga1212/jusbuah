<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants');
            $table->foreignId('kurir_id')->nullable()->constrained('users');
            $table->foreignId('admin_id')->constrained('users');
            $table->date('tanggal');
            $table->enum('jenis', ['awal', 'tambahan']);
            $table->enum('status', ['pending', 'approved', 'rejected', 'selesai'])->default('pending');
            $table->string('foto_bukti')->nullable();
            $table->text('alasan_reject')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('shipments'); }
};
