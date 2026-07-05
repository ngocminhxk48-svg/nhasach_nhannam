<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'author', 'price', 'stock_quantity', 'image'];

    // Hàm quan hệ phải nằm TRONG class Book
    public function category() 
    {
        return $this->belongsTo(Category::class);
    }
}