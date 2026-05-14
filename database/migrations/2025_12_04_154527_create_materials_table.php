<?php

// database/migrations/2025_12_04_000002_create_materials_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Tên vật liệu
            $table->text('description')->nullable(); // Mô tả
            $table->decimal('quantity', 12, 3)->default(0); // Số lượng
            $table->string('unit')->default('pcs'); // Đơn vị (pcs, kg, l...)
            $table->date('import_date')->nullable(); // Ngày nhập
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('materials');
    }
};