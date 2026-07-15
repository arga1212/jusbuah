<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained('menus');
            $table->foreignId('fruit_id')->constrained('fruits');
            $table->decimal('gram_per_cup', 8, 2);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('recipes'); }
};
