<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $expenses = ['Ăn uống', 'Mua sắm', 'Giải trí', 'Hóa đơn', 'Di chuyển', 'Khác'];
        $incomes = ['Lương', 'Đầu tư', 'Kinh doanh', 'Khác'];

        foreach ($expenses as $item) {
            Category::create([
                'name' => $item,
                'type' => 'expense',
            ]);
        }

        foreach ($incomes as $item) {
            Category::create([
                'name' => $item,
                'type' => 'income',
            ]);
        }
    }
}
