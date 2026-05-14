<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        $materials = [
            [
                'name' => 'Đất sét trắng',
                'description' => 'Nguyên liệu chính để tạo hình gốm',
                'quantity' => 50,
                'unit' => 'kg',
                'import_date' => '2025-12-01',
            ],
            [
                'name' => 'Men xanh',
                'description' => 'Men phủ tạo màu xanh ngọc',
                'quantity' => 20,
                'unit' => 'l',
                'import_date' => '2025-12-02',
            ],
            [
                'name' => 'Bàn xoay',
                'description' => 'Dụng cụ tạo hình gốm',
                'quantity' => 3,
                'unit' => 'pcs',
                'import_date' => '2025-12-03',
            ],
        ];

        foreach ($materials as $m) {
            DB::table('materials')->insert(array_merge($m, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}