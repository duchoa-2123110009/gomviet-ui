<?php

// database/migrations/2025_12_04_000003_create_inventory_logs_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('inventory_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained('materials')->cascadeOnDelete();
            $table->enum('type', ['in','out','adjust']);
            $table->decimal('quantity', 12, 3); // dương cho in, dương cho out (xử lý theo type)
            $table->string('unit')->nullable(); // override nếu khác
            $table->foreignId('workshop_id')->nullable()->constrained('workshops')->nullOnDelete();
            $table->string('reference')->nullable(); // mã phiếu/ghi chú
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('inventory_logs');
    }
};