<style>
    :root { --main-green: #2e7d32; }
    .admin-container { max-width: 900px; margin: 50px auto; padding: 30px; background: #fff; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
    h2 { color: var(--main-green); text-align: center; }
    
    .header-actions { display: flex; justify-content: space-between; margin-bottom: 20px; align-items: center; }
    .btn-add { background: var(--main-green); color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; font-weight: bold; }
    .btn-home { background: #333; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; }

    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th { background: var(--main-green); color: white; padding: 12px; }
    td { padding: 12px; border: 1px solid #ddd; text-align: center; }
    tr:nth-child(even) { background-color: #f9f9f9; }

    .btn-delete { background: #d32f2f; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; }
    .btn-delete:hover { background: #b71c1c; }
</style>

<div class="admin-container">
    <h2>Quản lý kho sách</h2>
    
    <div class="header-actions">
        <a href="{{ route('admin.create') }}" class="btn-add">+ Thêm sách mới</a>
        <a href="/" class="btn-home">← Về trang chủ</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tên sách</th>
                <th>Tác giả</th>
                <th>Giá</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
            <tr>
                <td>{{ $book->name }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ number_format($book->price) }} đ</td>
                <td>
                    <form action="{{ route('admin.delete', $book->id) }}" method="POST" onsubmit="return confirm('Bạn chắc chắn muốn xóa?')">
                        @csrf
                        <button type="submit" class="btn-delete">Xóa</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>