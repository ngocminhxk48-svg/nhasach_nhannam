<style>
    :root { --main-green: #2e7d32; }
    .cart-container { display: flex; gap: 20px; padding: 20px; max-width: 1200px; margin: auto; }
    .cart-items { flex: 2; background: white; padding: 20px; border-radius: 8px; }
    .cart-summary { flex: 1; background: #f9f9f9; padding: 20px; border-radius: 8px; border: 1px solid #ddd; }
    
    .product-row { display: flex; align-items: center; border-bottom: 1px solid #eee; padding: 15px 0; }
    .product-row img { width: 80px; margin-right: 15px; border-radius: 4px; }
    
    /* Nút Tiếp tục mua hàng */
    .btn-continue { display: inline-block; margin-top: 15px; color: var(--main-green); text-decoration: none; font-weight: bold; }
    .btn-continue:hover { text-decoration: underline; }
    
    /* Nút xóa */
    .btn-remove { color: red; border: 1px solid red; background: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; }
    .btn-remove:hover { background: red; color: white; }
    
    .btn-checkout { width: 100%; background: var(--main-green); color: white; padding: 15px; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }
    h2 { color: var(--main-green); margin-bottom: 20px; }
</style>

<div class="cart-container">
    <div class="cart-items">
        <h2>Danh sách sản phẩm ({{ count($cartItems ?? []) }})</h2>
        <hr style="border: 0; border-top: 2px solid var(--main-green);">
        
        @forelse($cartItems ?? [] as $id => $item)
        <div class="product-row">
            <img src="/images/{{ is_array($item) ? ($item['image'] ?? 'default.png') : ($item->image ?? 'default.png') }}" alt="book">
            <div style="flex-grow: 1; margin-left: 15px;">
                <strong>{{ is_array($item) ? ($item['name'] ?? 'Không tên') : ($item->name ?? 'Không tên') }}</strong>
                <p style="color: var(--main-green); font-weight: bold;">
                    {{ number_format(is_array($item) ? ($item['price'] ?? 0) : ($item->price ?? 0)) }}đ
                </p>
            </div>
            <!-- Nút loại bỏ sản phẩm -->
            <form action="{{ route('cart.remove', $id) }}" method="POST">
                @csrf
                <button type="submit" class="btn-remove">Xóa</button>
            </form>
        </div>
        @empty
        <p style="padding: 20px; text-align: center;">Giỏ hàng trống.</p>
        @endforelse

        <!-- Nút tiếp tục mua hàng -->
        <a href="/" class="btn-continue">← Tiếp tục mua hàng</a>
    </div>

    <div class="cart-summary">
        <h2>Thanh toán</h2>
        <div style="margin: 20px 0;">
            <p>Tạm tính: <strong>{{ number_format($totalPrice ?? 0) }}đ</strong></p>
        </div>
        <button class="btn-checkout">Thanh toán ngay</button>
    </div>
</div>