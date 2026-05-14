<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workshops', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // tiêu đề workshop
            $table->text('description')->nullable(); // mô tả
            $table->dateTime('start_time'); // thời gian bắt đầu
            $table->dateTime('end_time');   // thời gian kết thúc
            $table->integer('capacity')->default(0); // số lượng chỗ
            $table->decimal('price', 10, 2)->default(0); // giá
            $table->integer('max_people')->default(10);
        $table->integer('current_people')->default(0);
            $table->string('location')->nullable(); // địa điểm
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workshops');
    }
    
};