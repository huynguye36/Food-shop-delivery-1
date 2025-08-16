@extends('layout')
@section('content')


<!-- Slider Banner -->
<div class="post-slider">
    <i class="fa fa-chevron-left prev" aria-hidden="true"></i>
    <i class="fa fa-chevron-right next" aria-hidden="true"></i>

    <div class="post-wrapper">
        @foreach($banners as $banner)
        <div class="post">
            <img src="{{ asset($banner->anhbanner)}}" alt="Banner">
        </div>
        @endforeach
    </div>
</div>

<!-- Category Menu -->
<div class="category-menu">
    <div class="container">
        <div class="category-select-wrapper">
            <label for="category-select">Danh mục sản phẩm</label>
            <div class="category-select">
                <select id="category-select" onchange="changeCategory(this.value)">
                    <option value="{{ route('viewAll') }}">Tất cả</option>
                    @php
                        $danhmucs = App\Models\Danhmuc::all();
                    @endphp
                    @foreach($danhmucs as $danhmuc)
                    <option value="{{ route('category.products', $danhmuc->id_danhmuc) }}" 
                            {{ request()->is('category/' . $danhmuc->id_danhmuc) ? 'selected' : '' }}>
                        {{ $danhmuc->ten_danhmuc }}
                    </option>
                    @endforeach
                </select>
                <div class="select-arrow">
                    <i class="fas fa-chevron-down"></i>
                </div>
            </div>
        </div>
    </div>
</div>

@if(Session::has('success'))
<div id="successMessage" class="alert alert-success" role="alert">
    {{ Session::pull('success') }}
</div>
<script>
    setTimeout(function() {
        document.getElementById('successMessage').style.display = 'none';
    }, 2000);
</script>
@endif

<!-- Sản phẩm mới -->
<div class="body">
    <div class="body__mainTitle" id="spmoi">
        <h2><i class="fas fa-star text-warning"></i> Sản phẩm mới</h2>
    </div>

    <div class="post-slider2">
        <i class="fa fa-chevron-left prev2" aria-hidden="true"></i>
        <i class="fa fa-chevron-right next2" aria-hidden="true"></i>

        <div class="row">
            <div class="post-wrapper2">
                @foreach($sanphamMoi as $moi)
                <div class="col-lg-2_5 col-md-4 col-6 post2">
                    <a href="{{ route('detail', ['id' => $moi->id_sanpham]) }}">
                        <div class="product">
                            <div class="product__img">
                                <img src="{{ asset($moi->anhSp->first()->anh_sp) }}" alt="Product Image">
                            </div>
                            <div class="product__sale">
                                <div>
                                    @if($moi->soluong_con_lai <= 0)
                                    <span class="badge badge-danger">Hết hàng</span>
                                    @elseif($moi->giamgia)
                                    <span class="badge badge-warning">-{{$moi->giamgia}}%</span>
                                    @else 
                                    <span class="badge badge-success">Mới</span>
                                    @endif
                                </div>
                            </div>

                            <div class="product__content">
                                <div class="product__title">
                                    {{$moi->tensp}}
                                </div>

                                <div class="product__pride-oldPride">
                                    <span class="Price">
                                        <bdi>
                                            {{ number_format($moi->giasp, 0, ',', '.') }}
                                            <span class="currencySymbol">₫</span>
                                        </bdi>
                                    </span>
                                </div>

                                <div class="product__pride-newPride">
                                    <span class="Price">
                                        <bdi>
                                            {{ number_format($moi->giakhuyenmai, 0, ',', '.') }}
                                            <span class="currencySymbol">₫</span>
                                        </bdi>
                                    </span>
                                </div>
                                
                                <div class="product__rating">
                                    <i class="fas fa-star text-warning"></i>
                                    <span>{{ number_format($moi->danhgia, 1) }}</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Sản phẩm nổi bật -->
<div class="body">
    <div class="body__mainTitle" id="spnb">
        <h2><i class="fas fa-fire text-danger"></i> Sản phẩm nổi bật</h2>
    </div>

    <div class="post-slider2">
        <i class="fa fa-chevron-left prev2" aria-hidden="true"></i>
        <i class="fa fa-chevron-right next2" aria-hidden="true"></i>

        <div class="row">
            <div class="post-wrapper2">
                @foreach($noibats as $noibat)
                <div class="col-lg-2_5 col-md-4 col-6 post2">
                    <a href="{{ route('detail', ['id' => $noibat->id_sanpham]) }}">
                        <div class="product">
                            <div class="product__img">
                                <img src="{{ asset($noibat->anhSp->first()->anh_sp) }}" alt="Product Image">
                            </div>
                            <div class="product__sale">
                                <div>
                                    @if($noibat->soluong_con_lai <= 0)
                                    <span class="badge badge-danger">Hết hàng</span>
                                    @elseif($noibat->giamgia)
                                    <span class="badge badge-warning">-{{$noibat->giamgia}}%</span>
                                    @else 
                                    <span class="badge badge-success">Hot</span>
                                    @endif
                                </div>
                            </div>

                            <div class="product__content">
                                <div class="product__title">
                                    {{$noibat->tensp}}
                                </div>

                                <div class="product__pride-oldPride">
                                    <span class="Price">
                                        <bdi>
                                            {{ number_format($noibat->giasp, 0, ',', '.') }}
                                            <span class="currencySymbol">₫</span>
                                        </bdi>
                                    </span>
                                </div>

                                <div class="product__pride-newPride">
                                    <span class="Price">
                                        <bdi>
                                            {{ number_format($noibat->giakhuyenmai, 0, ',', '.') }}
                                            <span class="currencySymbol">₫</span>
                                        </bdi>
                                    </span>
                                </div>
                                
                                <div class="product__rating">
                                    <i class="fas fa-star text-warning"></i>
                                    <span>{{ number_format($noibat->danhgia, 1) }}</span>
                                    <small class="text-muted">({{ $noibat->soluongban }} đã bán)</small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Sản phẩm xếp hạng cao -->
<div class="body">
    <div class="body__mainTitle" id="xephang">
        <h2><i class="fas fa-trophy text-warning"></i> Xếp hạng cao</h2>
    </div>

    <div class="post-slider2">
        <i class="fa fa-chevron-left prev2" aria-hidden="true"></i>
        <i class="fa fa-chevron-right next2" aria-hidden="true"></i>

        <div class="row">
            <div class="post-wrapper2">
                @foreach($xepHangCao as $xephang)
                <div class="col-lg-2_5 col-md-4 col-6 post2">
                    <a href="{{ route('detail', ['id' => $xephang->id_sanpham]) }}">
                        <div class="product">
                            <div class="product__img">
                                <img src="{{ asset($xephang->anhSp->first()->anh_sp) }}" alt="Product Image">
                            </div>
                            <div class="product__sale">
                                <div>
                                    @if($xephang->soluong_con_lai <= 0)
                                    <span class="badge badge-danger">Hết hàng</span>
                                    @elseif($xephang->giamgia)
                                    <span class="badge badge-warning">-{{$xephang->giamgia}}%</span>
                                    @else 
                                    <span class="badge badge-info">Top</span>
                                    @endif
                                </div>
                            </div>

                            <div class="product__content">
                                <div class="product__title">
                                    {{$xephang->tensp}}
                                </div>

                                <div class="product__pride-oldPride">
                                    <span class="Price">
                                        <bdi>
                                            {{ number_format($xephang->giasp, 0, ',', '.') }}
                                            <span class="currencySymbol">₫</span>
                                        </bdi>
                                    </span>
                                </div>

                                <div class="product__pride-newPride">
                                    <span class="Price">
                                        <bdi>
                                            {{ number_format($xephang->giakhuyenmai, 0, ',', '.') }}
                                            <span class="currencySymbol">₫</span>
                                        </bdi>
                                    </span>
                                </div>
                                
                                <div class="product__rating">
                                    <i class="fas fa-star text-warning"></i>
                                    <span>{{ number_format($xephang->danhgia, 1) }}</span>
                                    <small class="text-muted">({{ $xephang->soluongban }} đã bán)</small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<section class="gallery" id="gallery">
    <div class="body__mainTitle">
        <h2 style="text-align: center;"><i class="fas fa-images text-info"></i> THƯ VIỆN ẢNH</h2>
    </div>
    <div class="owl-carousel custom-carousel owl-theme">
        @foreach($gallerys as $gallery)
        <div class="item ">
            <img src="{{ asset($gallery->anhgallery)}}" alt="gallery">
        </div>
        @endforeach
    </div>
    </div>
</section>

<!-- Tất cả sản phẩm -->
<div class="body">
    <div class="body__mainTitle" id="tcsp">
        <h2><i class="fas fa-th-large text-success"></i> Tất cả sản phẩm</h2>
    </div>

    <div class="row">
        @foreach($alls as $all)
        <div class="col-lg-2_5 col-md-4 col-6 post2">
            <a href="{{ route('detail', ['id' => $all->id_sanpham]) }}">
                <div class="product">
                    <div class="product__img">
                        <img src="{{$all->anhSp->first()->anh_sp}}" alt="Product Image">
                    </div>
                    <div class="product__sale">
                        <div>
                            @if($all->soluong_con_lai <= 0)
                            <span class="badge badge-danger">Hết hàng</span>
                            @elseif($all->giamgia)
                            <span class="badge badge-warning">-{{$all->giamgia}}%</span>
                            @else
                            <span class="badge badge-success">Mới</span>
                            @endif
                        </div>
                    </div>

                    <div class="product__content">
                        <div class="product__title">
                            {{$all->tensp}}
                        </div>

                        <div class="product__pride-oldPride">
                            <span class="Price">
                                <bdi>
                                    {{ number_format($all->giasp, 0, ',', '.') }}
                                    <span class="currencySymbol">₫</span>
                                </bdi>
                            </span>
                        </div>

                        <div class="product__pride-newPride">
                            <span class="Price">
                                <bdi>
                                    {{ number_format($all->giakhuyenmai, 0, ',', '.') }}
                                    <span class="currencySymbol">₫</span>
                                </bdi>
                            </span>
                        </div>
                        
                        <div class="product__rating">
                            <i class="fas fa-star text-warning"></i>
                            <span>{{ number_format($all->danhgia, 1) }}</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
    <center style="margin-top: 30px;">
        <a href="{{route('viewAll')}}" class="btn text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; padding: 12px 30px; border-radius: 25px; font-weight: bold;">
            <i class="fas fa-eye"></i> Xem thêm
        </a>
    </center>
</div>

<style>
.product__rating {
    margin-top: 8px;
    font-size: 12px;
}

.product__rating i {
    margin-right: 4px;
}

.badge {
    font-size: 10px;
    padding: 4px 8px;
}

.body__mainTitle h2 {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: bold;
    margin-bottom: 30px;
}

.product {
    transition: all 0.3s ease;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.product:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.product__img img {
    transition: transform 0.3s ease;
}

.product:hover .product__img img {
    transform: scale(1.05);
}
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
<script>
    var swiper = new Swiper(".gallery-slider", {
        grabCursor: true,
        loop: true,
        centeredSlides: true,
        spaceBetween: 20,
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        breakpoints: {
            0: {
                slidesPerView: 1,
            },
            700: {
                slidesPerView: 2,
            },
        }
    })
    $(".custom-carousel").owlCarousel({
        autoWidth: true,
        loop: true
    });
    $(document).ready(function() {
        $(".custom-carousel .item").click(function() {
            $(".custom-carousel .item").not($(this)).removeClass("active");
            $(this).toggleClass("active");
        });
    });
</script>
@endsection