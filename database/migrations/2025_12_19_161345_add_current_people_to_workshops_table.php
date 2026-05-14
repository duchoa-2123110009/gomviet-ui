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
    Schema::table('workshops', function (Blueprint $table) {
        if (!Schema::hasColumn('workshops', 'current_people')) {
            $table->integer('current_people')->default(0);
        }
    });
}

public function down(): void
{
    Schema::table('workshops', function (Blueprint $table) {
        if (Schema::hasColumn('workshops', 'current_people')) {
            $table->dropColumn('current_people');
        }
    });
}

};
