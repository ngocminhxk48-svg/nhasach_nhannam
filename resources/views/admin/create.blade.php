<style>
    :root { --main-green: #2e7d32; }
    .form-container { max-width: 500px; margin: 50px auto; padding: 30px; border: 1px solid #ddd; border-radius: 12px; background: #ffffff; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
    h2 { color: var(--main-green); text-align: center; margin-bottom: 25px; }
    label { font-weight: bold; color: #333; }
    input { width: 100%; padding: 10px; margin: 8px 0 15px 0; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
    .btn-save { width: 100%; background: var(--main-green); color: white; padding: 12px; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; }
    .btn-save:hover { background: #1b5e20; }
    .btn-back { display: block; text-align: center; margin-top: 15px; color: #555; text-decoration: none; }
</style>

<div class="form-container">
    <h2>Thêm sách mới</h2>
    <form action="{{ route('admin.store') }}" method="POST">
        @csrf
        <div>
            <label>Tên sách:</label>
            <input type="text" name="name" required>
        </div>
        <div>
            <label>Tác giả:</label>
            <input type="text" name="author" required>
        </div>
        <div>
            <label>Giá:</label>
            <input type="number" name="price" required>
        </div>
        <div>
            <label>Tên file ảnh (vd: book.jpg):</label>
            <input type="text" name="image" required>
        </div>
        <div>
            <label>Số lượng kho:</label>
            <input type="number" name="stock_quantity" value="0">
        </div>
        
        <button type="submit" class="btn-save">Lưu sách</button>
        <a href="{{ route('admin.books') }}" class="btn-back">← Quay lại danh sách</a>
        <!-- Thêm đoạn này vào dưới thẻ <a href="{{ route('admin.books') }}" class="btn-back">...</a> -->
<a href="/" style="display: block; text-align: center; margin-top: 10px; color: #d32f2f; text-decoration: none; font-size: 14px;">
    ← Quay về trang chủ
</a>
    </form>
</div>