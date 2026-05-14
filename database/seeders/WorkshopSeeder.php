<?php

// database/seeders/WorkshopSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class WorkshopSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('workshops')->insert([
            'title' => 'Workshop Gốm cơ bản',
            'description' => 'Khóa học làm gốm cho người mới bắt đầu',
            'start_time' => Carbon::now()->addDays(1),
            'end_time' => Carbon::now()->addDays(1)->addHours(3),
            'capacity' => 15,
            'price' => 250000,
            'location' => 'Xưởng gốm Quận 2',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}