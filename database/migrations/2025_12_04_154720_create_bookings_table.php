<?php

// database/migrations/2025_12_04_000004_create_bookings_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workshop_id')->constrained('workshops')->cascadeOnDelete();
            $table->string('customer_name');
            $table->string('customer_phone')->nullable();
            $table->string('customer_email')->nullable();
            $table->integer('seats')->default(1);
            $table->enum('status', ['pending','confirmed','canceled','completed'])->default('pending'); // giữ cái này
            $table->decimal('total_amount', 10, 2);
            $table->string('payment_status')->default('unpaid'); // giữ cái này
            $table->string('vnp_txn_ref')->nullable(); // unpaid, paid, refunded
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('bookings');
    }
};
