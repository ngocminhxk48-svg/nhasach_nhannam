<?php

namespace App\Http\Controllers;

use App\Models\Book; // Thêm dòng này để gọi được Model Book
use App\Services\BookService; 
use Illuminate\Http\Request;

class BookController extends Controller
{
    protected BookService $bookService;

    public function __construct(BookService $bookService)
    {
        $this->bookService = $bookService;
    }

   public function index(Request $request)
{
    // Nếu có tìm kiếm thì lọc, không thì lấy TẤT CẢ (dù category_id là gì đi nữa)
    if ($request->has('search') && !empty($request->search)) {
        $books = Book::where('name', 'like', '%' . $request->search . '%')->get();
    } else {
        $books = Book::all(); // Lệnh này lấy sạch không sót cuốn nào
    }

    return view('welcome', compact('books'));
}
    public function show($id)
{
    // Tìm sách theo ID, nếu không thấy sẽ trả về lỗi 404
    $book = Book::findOrFail($id); 
    return view('book_detail', compact('book'));
}
public function category($id)
{
    // Tìm danh mục, nếu không thấy thì báo lỗi 404
    $category = \App\Models\Category::findOrFail($id);
    
    // Lấy sách thuộc danh mục đó
    $books = \App\Models\Book::where('category_id', $id)->get();
    
    return view('welcome', compact('books'));
}
}