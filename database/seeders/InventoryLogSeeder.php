<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Workshop;
use App\Models\Material; // model vật liệu

class InventoryLogSeeder extends Seeder
{
    public function run(): void
    {
        $materials = Material::pluck('id')->toArray(); // lấy id thực của tất cả vật liệu
        $workshops = Workshop::pluck('id')->toArray(); // lấy id workshop thực

        if (empty($materials) || empty($workshops)) {
            $this->command->info('Không có vật liệu hoặc workshop để seed!');
            return;
        }

        for ($i = 1; $i <= 20; $i++) {
            DB::table('inventory_logs')->insert([
                'material_id' => $materials[array_rand($materials)], // chọn random id có thực
                'type' => ['in','out'][rand(0,1)],
                'quantity' => rand(1, 10),
                'unit' => 'kg',
                'workshop_id' => $workshops[array_rand($workshops)], // chọn random workshop tồn tại
                'reference' => 'REF-' . $i,
                'note' => 'Nhật ký nhập/xuất thử nghiệm',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
