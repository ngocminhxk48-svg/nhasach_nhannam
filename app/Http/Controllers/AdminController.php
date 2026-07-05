<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class AdminController extends Controller
{
    public function index() {
        $books = Book::all();
        return view('admin.index', compact('books'));
    }

    public function create() {
        return view('admin.create');
    }

   public function store(Request $request) {
    // Validate đúng với các ô trong form
    $data = $request->validate([
        'name' => 'required',
        'author' => 'required',
        'price' => 'required|numeric',
        'image' => 'required',
        'stock_quantity' => 'nullable|numeric',
    ]);

    // Nếu không nhập số lượng thì mặc định là 0
    if (!isset($data['stock_quantity'])) {
        $data['stock_quantity'] = 0;
    }

    Book::create($data);
    return redirect()->route('admin.books')->with('success', 'Thêm sách thành công!');
}
    public function destroy($id) {
        Book::findOrFail($id)->delete();
        return redirect()->route('admin.books')->with('success', 'Đã xóa sách!');
    }
}