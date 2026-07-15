<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('closing_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sales_closing_id')->constrained('sales_closings');
            $table->foreignId('menu_id')->constrained('menus');
            $table->integer('jumlah_cup');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('closing_details'); }
};
