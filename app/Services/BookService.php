<?php

namespace App\Services;

use App\Models\Book;

class BookService
{
    // Lấy sách để hiển thị ở trang chủ
    public function getFeaturedBooks()
    {
      return Book::all();
    }
}