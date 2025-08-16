@extends('layout')
@section('content')

<style>
    .products-section {
        padding: 50px 0;
    }
    
    .section-title {
        text-align: center;
        margin-bottom: 40px;
        color: #333;
        font-size: 32px;
        font-weight: bold;
    }
    
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 30px;
        margin-top: 30px;
    }
    
    .product-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    
    .product-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    
    .product-card:hover .product-image {
        transform: scale(1.05);
    }
    
    .product-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        padding: 5px 10px;
        border-radius: 15px;
        font-size: 12px;
        font-weight: bold;
    }
    
    .badge-new {
        background: #28a745;
        color: white;
    }
    
    .badge-sale {
        background: #ffc107;
        color: #333;
    }
    
    .badge-out {
        background: #dc3545;
        color: white;
    }
    
    .product-info {
        padding: 20px;
    }
    
    .product-title {
        font-size: 16px;
        font-weight: bold;
        margin-bottom: 10px;
        color: #333;
        line-height: 1.4;
    }
    
    .product-price {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
    }
    
    .old-price {
        color: #999;
        text-decoration: line-through;
        font-size: 14px;
    }
    
    .new-price {
        color: #e74c3c;
        font-size: 18px;
        font-weight: bold;
    }
    
    .product-rating {
        display: flex;
        align-items: center;
        gap: 5px;
        margin-bottom: 15px;
    }
    
    .rating-stars {
        color: #ffc107;
    }
    
    .rating-text {
        font-size: 12px;
        color: #666;
    }
    
    .product-actions {
        display: flex;
        gap: 10px;
    }
    
    .btn-add-cart {
        flex: 1;
        padding: 10px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        text-align: center;
    }
    
    .btn-add-cart:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        color: white;
        text-decoration: none;
    }
    
    .btn-buy-now {
        flex: 1;
        padding: 10px;
        background: linear-gradient(135deg, #ff4757 0%, #ff3742 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        text-align: center;
    }
    
    .btn-buy-now:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        color: white;
        text-decoration: none;
    }
    
    .no-products {
        text-align: center;
        padding: 50px;
        color: #666;
    }
    
    .no-products i {
        font-size: 48px;
        color: #ddd;
        margin-bottom: 20px;
    }
    
    /* Custom Pagination */
    .custom-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 40px;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    .custom-pagination .page-item {
        list-style: none;
        margin: 0 5px;
    }
    
    .custom-pagination .page-link {
        padding: 12px 16px;
        border: 2px solid #ddd;
        background: white;
        color: #333;
        text-decoration: none;
        border-radius: 8px;
        transition: all 0.3s ease;
        font-weight: 600;
        min-width: 45px;
        text-align: center;
        display: inline-block;
    }
    
    .custom-pagination .page-link:hover {
        background: #667eea;
        color: white;
        border-color: #667eea;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    
    .custom-pagination .page-item.active .page-link {
        background: #28a745;
        color: white;
        border-color: #28a745;
        box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3);
    }
    
    .custom-pagination .page-item.disabled .page-link {
        background: #f8f9fa;
        color: #6c757d;
        border-color: #ddd;
        cursor: not-allowed;
        opacity: 0.6;
    }
    
    .custom-pagination .page-item.disabled .page-link:hover {
        transform: none;
        background: #f8f9fa;
        color: #6c757d;
        border-color: #ddd;
        box-shadow: none;
    }
    
    .pagination-info {
        text-align: center;
        margin-bottom: 20px;
        color: #666;
        font-size: 14px;
    }
</style>

<!-- Products Section -->
<div class="products-section">
    <div class="container">
        <h2 class="section-title">
            @if(isset($danhmuc))
                {{ $danhmuc->ten_danhmuc }}
            @else
                Tất cả sản phẩm
            @endif
        </h2>
        
        @if($sanphams->count() > 0)
        <div class="pagination-info">
            Hiển thị {{ $sanphams->firstItem() }} đến {{ $sanphams->lastItem() }} trong tổng số {{ $sanphams->total() }} kết quả
        </div>
        
        <div class="product-grid">
            @foreach($sanphams as $sanpham)
            <div class="product-card">
                <div style="position: relative;">
                    <img src="{{ asset($sanpham->anhSp->first()->anh_sp) }}" alt="{{ $sanpham->tensp }}" class="product-image">
                    
                    @php $availableQuantity = $sanpham->soluong - $sanpham->soluongban; @endphp
                    @if($availableQuantity <= 0)
                        <span class="product-badge badge-out">Hết hàng</span>
                    @elseif($sanpham->giamgia > 0)
                        <span class="product-badge badge-sale">-{{ $sanpham->giamgia }}%</span>
                    @else
                        <span class="product-badge badge-new">Mới</span>
                    @endif
                </div>
                
                <div class="product-info">
                    <h3 class="product-title">
                        <a href="{{ route('detail', $sanpham->id_sanpham) }}" style="color: inherit; text-decoration: none;">
                            {{ $sanpham->tensp }}
                        </a>
                    </h3>
                    
                    <div class="product-price">
                        @if($sanpham->giamgia > 0)
                            <span class="old-price">{{ number_format($sanpham->giasp, 0, ',', '.') }}₫</span>
                        @endif
                        <span class="new-price">{{ number_format($sanpham->giakhuyenmai, 0, ',', '.') }}₫</span>
                    </div>
                    
                    <div class="product-rating">
                        <div class="rating-stars">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $sanpham->danhgia)
                                    <i class="fas fa-star"></i>
                                @elseif ($i == ceil($sanpham->danhgia) && $sanpham->danhgia - floor($sanpham->danhgia) >= 0.5)
                                    <i class="fas fa-star-half-alt"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                        </div>
                        <span class="rating-text">{{ number_format($sanpham->danhgia, 1) }}</span>
                    </div>
                    
                    <div class="product-actions">
                        @if($availableQuantity > 0)
                            <a href="{{ route('add_to_cart', $sanpham->id_sanpham) }}" class="btn-add-cart">
                                <i class="fas fa-shopping-cart"></i> Thêm
                            </a>
                            <a href="{{ route('order', $sanpham->id_sanpham) }}" class="btn-buy-now">
                                <i class="fas fa-bolt"></i> Mua
                            </a>
                        @else
                            <button type="button" class="btn-add-cart" disabled style="opacity: 0.6;">
                                <i class="fas fa-times"></i> Hết hàng
                            </button>
                            <button type="button" class="btn-buy-now" disabled style="opacity: 0.6;">
                                <i class="fas fa-times"></i> Không thể mua
                            </button>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Custom Pagination -->
        @if($sanphams->hasPages())
        <div class="custom-pagination">
            {{-- Previous Page Link --}}
            @if ($sanphams->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">« Trước</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $sanphams->previousPageUrl() }}" rel="prev">« Trước</a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($sanphams->getUrlRange(1, $sanphams->lastPage()) as $page => $url)
                @if ($page == $sanphams->currentPage())
                    <li class="page-item active">
                        <span class="page-link">{{ $page }}</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($sanphams->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $sanphams->nextPageUrl() }}" rel="next">Sau »</a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link">Sau »</span>
                </li>
            @endif
        </div>
        @endif
        
        @else
        <div class="no-products">
            <i class="fas fa-box-open"></i>
            <h3>Không có sản phẩm nào trong danh mục này</h3>
            <p>Vui lòng thử chọn danh mục khác hoặc quay lại trang chủ</p>
            <a href="{{ route('viewAll') }}" class="btn btn-primary mt-3">
                <i class="fas fa-home"></i> Xem tất cả sản phẩm
            </a>
        </div>
        @endif
    </div>
</div>

@endsection 