<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    DB::statement("ALTER TABLE users MODIFY roles ENUM('admin','staff','customer') NOT NULL DEFAULT 'customer'");
}

public function down()
{
    DB::statement("ALTER TABLE users MODIFY roles ENUM('admin','customer') NOT NULL DEFAULT 'customer'");
}
};
