<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book; 

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
  public function run()
{
    Book::truncate();
    Book::create(['name' => 'Số Đỏ', 'author' => 'Vũ Trọng Phụng', 'price' => 85000, 'stock_quantity' => 10, 'image' => 'sodo.png']); 
    Book::create(['name' => 'Giết con chim nhại', 'author' => 'Harper Lee', 'price' => 120000, 'stock_quantity' => 5, 'image' => 'gietconchimnhai.png']);
   Book::create(['name' => 'Đắc Nhân Tâm', 'author' => 'Dale Carnegie', 'price' => 98000, 'stock_quantity' => 15, 'image' => 'dacnhantam.png']);
   Book::create(['name' => 'Tuổi trẻ đáng giá bao nhiêu', 'author' => 'Rosie Nguyễn', 'price' => 88000, 'stock_quantity' => 12, 'image' => 'tuoitredanggiabaonhieu.png']);
   Book::create(['name' => 'Dế Mèn Phiêu Lưu Ký', 'author' => 'Tô Hoài', 'price' => 55000, 'stock_quantity' => 25, 'image' => 'demenphieuluuky.png']);
    Book::create(['name' => 'Nhà giả kim', 'author' => 'Paulo Coelho', 'price' => 75000, 'stock_quantity' => 20, 'image' => 'nhagiakim.png']);
}
}