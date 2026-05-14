<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('bookings')->insert([
            'workshop_id' => 1, // phải khớp với workshop vừa seed
            'customer_name' => 'Khách hàng 1',
            'customer_phone' => '0905123456',
            'customer_email' => 'customer1@example.com',
            'seats' => 2,
            'status' => 'confirmed',
            'total_amount' => 500000,
            'payment_status' => 'paid',
            'note' => 'Đặt chỗ cho workshop gốm',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}