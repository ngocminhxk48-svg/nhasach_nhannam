<!DOCTYPE html>
<html>
<body>
    <div style="padding: 50px;">
        <a href="/">« Quay lại trang chủ</a>
        <div style="display: flex; gap: 40px; margin-top: 20px;">
            <img src="{{ asset('images/' . $book->image) }}" style="width: 300px;">
            <div>
                <h1>{{ $book->name }}</h1>
                <p>Tác giả: {{ $book->author }}</p>
                <p style="color: red; font-size: 20px;">{{ number_format($book->price) }} đ</p>
                
                <!-- Form Thêm vào giỏ hàng -->
                <form action="{{ route('cart.add', $book->id) }}" method="POST">
                    @csrf
                    <button type="submit" style="background: #333; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 4px;">
                        Thêm vào giỏ hàng
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>