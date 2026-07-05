<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        Category::insert([
            ['name' => 'Văn học'],
            ['name' => 'Kinh tế'],
            ['name' => 'Thiếu nhi'],
            ['name' => 'Ấn phẩm đặc biệt'],
        ]);
    }
}