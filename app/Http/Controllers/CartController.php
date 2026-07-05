<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class CartController extends Controller
{
    // Hiển thị giỏ hàng
   public function index() 
{
    // 1. Lấy giỏ hàng từ session
    $cartItems = session()->get('cart', []);
    
    // 2. Tính tổng tiền
    $totalPrice = 0;
    foreach ($cartItems as $item) {
        $totalPrice += $item['price'] * $item['quantity'];
    }

    // 3. Truyền dữ liệu sang view 'cart'
    return view('cart', compact('cartItems', 'totalPrice'));
}

    // Thêm vào giỏ hàng
    public function add($id) {
        $book = Book::find($id);
        if (!$book) {
            return redirect()->back()->with('error', 'Sách không tồn tại!');
        }

        $cart = session()->get('cart', []);
        
        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $book->name,
                "quantity" => 1,
                "price" => $book->price,
                "image" => $book->image
            ];
        }
        
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Đã thêm vào giỏ hàng!');
    }

    // Xóa khỏi giỏ hàng
    public function remove($id) {
        $cart = session()->get('cart', []);
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->route('cart.index')->with('success', 'Đã xóa sản phẩm!');
    }
}