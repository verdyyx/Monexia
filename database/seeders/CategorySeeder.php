<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // Pemasukan
            ['name' => 'Gaji', 'type' => 'income', 'icon' => 'briefcase', 'color_hex' => '#34D399'],
            ['name' => 'Bonus', 'type' => 'income', 'icon' => 'gift', 'color_hex' => '#6EE7B7'],
            ['name' => 'Freelance & Usaha', 'type' => 'income', 'icon' => 'laptop', 'color_hex' => '#10B981'],
            ['name' => 'Investasi', 'type' => 'income', 'icon' => 'trending-up', 'color_hex' => '#2DD4BF'],
            ['name' => 'Hadiah', 'type' => 'income', 'icon' => 'sparkles', 'color_hex' => '#A99BE8'],
            ['name' => 'Pemasukan Lainnya', 'type' => 'income', 'icon' => 'plus-circle', 'color_hex' => '#94A3B8'],

            // Pengeluaran
            ['name' => 'Makanan & Minuman', 'type' => 'expense', 'icon' => 'utensils', 'color_hex' => '#F87171'],
            ['name' => 'Transportasi', 'type' => 'expense', 'icon' => 'car', 'color_hex' => '#FB923C'],
            ['name' => 'Belanja', 'type' => 'expense', 'icon' => 'shopping-bag', 'color_hex' => '#F472B6'],
            ['name' => 'Tagihan & Utilitas', 'type' => 'expense', 'icon' => 'zap', 'color_hex' => '#FBBF24'],
            ['name' => 'Kesehatan', 'type' => 'expense', 'icon' => 'heart-pulse', 'color_hex' => '#38BDF8'],
            ['name' => 'Pendidikan', 'type' => 'expense', 'icon' => 'book-open', 'color_hex' => '#818CF8'],
            ['name' => 'Hiburan', 'type' => 'expense', 'icon' => 'gamepad-2', 'color_hex' => '#C084FC'],
            ['name' => 'Cicilan & Hutang', 'type' => 'expense', 'icon' => 'credit-card', 'color_hex' => '#EF4444'],
            ['name' => 'Tabungan', 'type' => 'expense', 'icon' => 'piggy-bank', 'color_hex' => '#A99BE8'],
            ['name' => 'Pengeluaran Lainnya', 'type' => 'expense', 'icon' => 'more-horizontal', 'color_hex' => '#94A3B8'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(
                [
                    'user_id' => null,
                    'name' => $cat['name'],
                    'type' => $cat['type'],
                    'is_default' => true,
                ],
                [
                    'icon' => $cat['icon'],
                    'color_hex' => $cat['color_hex'],
                ]
            );
        }
    }
}
