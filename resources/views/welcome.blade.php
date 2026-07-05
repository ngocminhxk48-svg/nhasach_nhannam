<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nhã Nam Bookstore</title>
    <style>
        body { font-family: 'Nunito', sans-serif; margin: 0; padding: 0; }
        /* Tầng 1: Contact */
        .top-bar { background: #f8f9fa; padding: 8px 20px; font-size: 12px; text-align: right; border-bottom: 1px solid #ddd; }
        /* Tầng 2: Logo & Search */
        .main-bar { display: flex; align-items: center; justify-content: space-between; padding: 20px 50px; }
        .logo { font-size: 24px; font-weight: bold; color: #d32f2f; cursor: pointer; }
        .search-box { width: 400px; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        /* Tầng 3: Menu */
        .menu-bar { background: #333; color: white; padding: 15px 50px; display: flex; gap: 20px; }
        .menu-bar a { color: white; text-decoration: none; font-weight: 600; }
        /* Banner */
        .banner { width: 100%; height: 300px; background: #eee; display: flex; align-items: center; justify-content: center; font-size: 30px; font-weight: bold; }
    </style>
</head>
<body>

    <!-- Tầng 1: Contact -->
    <div class="top-bar">
        Hệ thống cửa hàng | Về Nhã Nam | Contact: 0903244248
    </div>

   <!-- Tầng 2: Logo & Search -->
<div class="main-bar">
    <a href="/" style="text-decoration: none;">
        <div class="logo">NHÃ NAM BOOKSTORE</div>
    </a>
    
    <form action="/" method="GET" style="display: flex; gap: 5px;">
        <input type="text" name="search" class="search-box" 
               placeholder="Tìm kiếm sách..." value="{{ request('search') }}">
        <button type="submit" style="padding: 10px 20px; cursor: pointer;">Tìm</button>
    </form>
    
    <!-- Phân quyền hiển thị ở đây -->
    <div>
        <a href="{{ route('cart.index') }}">🛒 Giỏ hàng</a> | 
        
        @auth
            <!-- Nếu đã đăng nhập -->
            <strong>{{ auth()->user()->name }}</strong> 
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" style="border:none; background:none; cursor:pointer; color:red;">(Đăng xuất)</button>
            </form>
        @else
            <!-- Nếu chưa đăng nhập -->
            <a href="{{ route('login') }}">👤 Tài khoản</a>
        @endauth
    </div>
</div>

    <!-- Tầng 3: Menu -->
    <div class="menu-bar">
        <a href="/">TẤT CẢ</a>
        
        <!-- THÊM MỚI: Chỉ Admin mới thấy nút Cập nhật kho sách -->
        @if(auth()->check() && auth()->user()->role === 'admin')
            <a href="{{ route('admin.books') }}" style="color: #4CAF50; font-weight: bold;">CẬP NHẬT KHO SÁCH</a>
        @endif

        @foreach(\App\Models\Category::all() as $cat)
            <a href="{{ route('books.category', $cat->id) }}">{{ $cat->name }}</a>
        @endforeach
    </div>

    <!-- Banner -->
    <div class="banner">
        CHÀO HÈ RỰC RỠ - ƯU ĐÃI 30%
    </div>

    <!-- Khu vực hiển thị sách từ Database -->
    <div style="padding: 50px;">
        
        <!-- THÊM MỚI: Bố trí Tiêu đề và nút Thêm sách nằm ngang hàng nhau -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h2 style="margin: 0;">Sách nổi bật</h2>
            
            <!-- Chỉ Admin mới thấy nút Thêm sách -->
            @if(auth()->check() && auth()->user()->role === 'admin')
                <a href="{{ route('admin.create') }}" style="background: #2e7d32; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; font-weight: bold;">
                    [+] Thêm sách mới
                </a>
            @endif
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
            @foreach($books as $book)
                <div style="border: 1px solid #ddd; padding: 15px; border-radius: 8px; text-align: center; background: #fff;">
                    <img src="{{ asset('images/' . $book->image) }}" alt="{{ $book->name }}" 
                         style="width: 100%; height: 200px; object-fit: cover; border-radius: 4px;">
                    
                    <h3 style="font-size: 16px; margin: 15px 0 5px 0;">{{ $book->name }}</h3>
                    <p style="color: #666; font-size: 14px;">{{ $book->author }}</p>
                    <p style="color: #d32f2f; font-weight: bold;">{{ number_format($book->price) }} đ</p>
                    
                    <!-- Link Chi tiết -->
                    <a href="{{ route('books.show', $book->id) }}" style="display: block; margin-bottom: 10px; color: #555; text-decoration: underline;">Xem chi tiết</a>
                    
                    <!-- Form Mua ngay -->
                    <form action="{{ route('cart.add', $book->id) }}" method="POST">
                        @csrf
                        <button type="submit" style="background: #333; color: white; border: none; padding: 8px 15px; cursor: pointer; border-radius: 4px; width: 100%;">
                            Mua ngay
                        </button>
                    </form>

                    <!-- THÊM MỚI: Nút Bỏ sách dành cho Admin -->
                    @if(auth()->check() && auth()->user()->role === 'admin')
                        <form action="{{ route('admin.delete', $book->id) }}" method="POST" style="margin-top: 10px;" onsubmit="return confirm('Bạn chắc chắn muốn bỏ cuốn sách này?')">
                            @csrf
                            <button type="submit" style="background: #e53935; color: white; border: none; padding: 8px 15px; cursor: pointer; border-radius: 4px; width: 100%;">
                                Bỏ sách
                            </button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

</body>
</html>