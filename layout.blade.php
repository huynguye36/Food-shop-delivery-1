<?php

use App\Models\Khachhang;
use App\Models\Danhmuc;
use Illuminate\Support\Facades\Auth;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodShop - Cửa hàng đồ ăn ngon</title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('frontend/img/logo.jpg')}}" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-ys0BKqQbCyeNhqpe/lNl1dhq2BJvB5J1T4WPEWb9qIEG1YFUS3G+R3czm+3RfJ72 "/>

    <link rel=" stylesheet" href="{{ asset('frontend/css/bsgrid.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/style.min.css') }}" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta2/css/all.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.css">

    <style>
        /* Reset và Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-top: 80px;
            background: #f8f9fa;
        }
        
        /* Header & Navbar */
        .header {
            background: #ffffff;
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            border-bottom: 1px solid #e9ecef;
        }
        
        .navbar {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        /* Logo Section */
        .navbar__left {
            display: flex;
            align-items: center;
            gap: 40px;
        }
        
        .navbar__logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .navbar__logo:hover {
            transform: translateY(-2px);
        }
        
        .navbar__logo img {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .logo-text {
            color: #2c3e50;
            font-size: 28px;
            font-weight: 800;
            margin-left: 15px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Navigation Menu */
        .navbar__menu ul {
            display: flex;
            list-style: none;
            gap: 5px;
        }
        
        .navbar__menu ul li a {
            color: #495057;
            font-weight: 600;
            font-size: 15px;
            padding: 12px 20px;
            border-radius: 25px;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            background: transparent;
        }
        
        .navbar__menu ul li a:hover {
            color: #667eea;
            background: #f8f9ff;
            transform: translateY(-1px);
        }
        
        .navbar__menu ul li a::after {
            content: '';
            position: absolute;
            bottom: 8px;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        
        .navbar__menu ul li a:hover::after {
            width: 60%;
        }
        
        /* Search Bar */
        .navbar__center {
            flex: 1;
            max-width: 500px;
            margin: 0 30px;
        }
        
        .navbar__search {
            position: relative;
            width: 100%;
        }
        
        .navbar__search input {
            width: 100%;
            padding: 12px 50px 12px 20px;
            border: 2px solid #e9ecef;
            border-radius: 30px;
            font-size: 14px;
            background: #ffffff;
            transition: all 0.3s ease;
            outline: none;
        }
        
        .navbar__search input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .navbar__search input::placeholder {
            color: #adb5bd;
        }
        
        .navbar__search i {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #667eea;
            font-size: 16px;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        
        .navbar__search i:hover {
            color: #764ba2;
        }
        
        /* Right Section */
        .navbar__right {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-name {
            color: #495057;
            font-weight: 600;
            font-size: 14px;
            padding: 8px 16px;
            background: #f8f9ff;
            border-radius: 20px;
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
        }
        
        .user-name:hover {
            background: #667eea;
            color: white;
            transform: translateY(-1px);
        }
        
        /* Shopping Cart */
        .navbar__shoppingCart {
            position: relative;
            background: #f8f9ff;
            padding: 12px;
            border-radius: 50%;
            transition: all 0.3s ease;
            border: 1px solid #e9ecef;
            cursor: pointer;
        }
        
        .navbar__shoppingCart:hover {
            background: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }
        
        .navbar__shoppingCart:hover img {
            filter: brightness(0) invert(1);
        }
        
        .navbar__shoppingCart span {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #e74c3c;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: bold;
            border: 2px solid white;
        }
        
        /* Login/Logout Buttons */
        .logout button, .login a {
            background: #667eea;
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
        }
        
        .logout button:hover, .login a:hover {
            background: #764ba2;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }
        
        .logout button i, .login a i {
            color: white;
            font-size: 16px;
        }
        
        /* Category Menu */
        .category-menu {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 20px 0;
            margin-top: 0;
            border-bottom: 1px solid #e9ecef;
            position: relative;
            z-index: 100;
        }
        
        .category-menu .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .category-select-wrapper {
            display: flex;
            align-items: center;
            gap: 15px;
            max-width: 400px;
            margin: 0 auto;
        }
        
        .category-select-wrapper label {
            font-weight: 600;
            color: #495057;
            font-size: 16px;
            white-space: nowrap;
        }
        
        .category-select {
            position: relative;
            flex: 1;
        }
        
        .category-select select {
            width: 100%;
            padding: 12px 45px 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            background: #ffffff;
            font-size: 14px;
            color: #495057;
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            transition: all 0.3s ease;
        }
        
        .category-select select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .select-arrow {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #667eea;
            font-size: 12px;
            pointer-events: none;
            transition: transform 0.3s ease;
        }
        
        .category-select select:focus + .select-arrow {
            transform: translateY(-50%) rotate(180deg);
        }
        
        .category-select select option {
            padding: 10px;
            background: white;
            color: #495057;
        }
        
        .category-select select option:hover {
            background: #f8f9ff;
        }
        
        /* Footer */
        footer {
            background: #2c3e50;
            color: white;
            padding: 50px 0 20px;
        }
        
        .footer__info-content h4 {
            color: #f39c12;
            margin-bottom: 20px;
            font-weight: bold;
        }
        
        .footer__info-content a {
            color: #ecf0f1;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer__info-content a:hover {
            color: #f39c12;
        }
        
        .footer__social a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: #f39c12;
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            margin: 0 5px;
            transition: all 0.3s ease;
        }
        
        .footer__social a:hover {
            background: #e67e22;
            transform: translateY(-3px);
        }
        
        /* Go to top button */
        .go-to-top {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #667eea;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }
        
        .go-to-top:hover {
            background: #764ba2;
            transform: translateY(-3px);
        }
        
        /* Responsive Design */
        @media (max-width: 1024px) {
            .navbar {
                padding: 0 15px;
            }
            
            .navbar__left {
                gap: 25px;
            }
            
            .logo-text {
                font-size: 24px;
            }
        }
        
        @media (max-width: 768px) {
            body {
                padding-top: 120px;
            }
            
            .navbar {
                flex-direction: column;
                height: auto;
                padding: 15px;
                gap: 15px;
            }
            
            .navbar__left {
                gap: 15px;
                width: 100%;
                justify-content: center;
            }
            
            .navbar__center {
                margin: 0;
                max-width: 100%;
                order: 3;
            }
            
            .navbar__search {
                max-width: 350px;
            }
            
            .navbar__right {
                gap: 10px;
            }
            
            .category-menu {
                margin-top: 0;
            }
            
            .category-select-wrapper {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
            
            .category-select-wrapper label {
                font-size: 14px;
            }
            
            .category-select select {
                font-size: 13px;
                padding: 10px 40px 10px 12px;
            }
        }
        
        @media (max-width: 480px) {
            .navbar__menu ul {
                gap: 3px;
            }
            
            .navbar__menu ul li a {
                padding: 10px 15px;
                font-size: 13px;
            }
            
            .navbar__search input {
                font-size: 13px;
                padding: 10px 45px 10px 15px;
            }
            
            .category-item {
                padding: 8px 12px;
                font-size: 12px;
            }
            
            .logo-text {
                font-size: 20px;
                margin-left: 10px;
            }
            
            .user-name {
                font-size: 12px;
                padding: 6px 12px;
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="navbar">
            <div class="navbar__left">
                <a href="{{ URL::to('/')}}" class="navbar__logo">
                    <img src="{{ asset('frontend/img/foodshop_logo.png') }}" alt="FoodShop Logo" style="width: 50px; height: 50px;">
                    <span class="logo-text">FoodShop</span>
                </a>

                <div class="navbar__menu">
                    <ul>
                        <li><a href="{{ URL::to('/')}}">Trang chủ</a></li>
                        <li><a href="{{ URL::to('/donhang')}}">Đơn hàng</a></li>
                        <li><a href="{{ URL::to('profile')}}">Tài khoản</a></li>
                    </ul>
                </div>
            </div>

            <div class="navbar__center">
                <form action="{{route('search')}}" method="GET" class="navbar__search">
                    <input type="text" value="" placeholder="Tìm kiếm món ăn ngon..." name="tukhoa" class="search" required>
                    <i class="fa fa-search" id="searchBtn"></i>
                </form>
            </div>

            <div class="navbar__right">
                @if (Auth::check())
                <?php $user = Auth::user(); ?>
                <?php $khachhang = Khachhang::where('idtaikhoan', $user->idtaikhoan)->first(); ?>
                <span class="user-name">{{$khachhang->hoten}}</span>
                <div class="logout">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"><i class="fas fa-sign-out-alt"></i></button>
                    </form>
                </div>
                @else
                <div class="login">
                    <a href="{{ URL::to('login') }}"><i class="fa fa-user"></i></a>
                </div>
                @endif

                <a href="{{ route('cart') }}" class="navbar__shoppingCart">
                    <img src="{{ asset('frontend/img/shopping-cart.svg') }}" style="width: 24px;" alt="Giỏ hàng">
                    @php
                    $cartCount = 0;
                    if (Auth::check()) {
                    $khachhangId = $khachhang->id_kh;
                    $cartCount = DB::table('giohang')
                    ->where('khachhang_id', $khachhangId)
                    ->count();
                    }
                    @endphp
                    <span>{{ $cartCount }}</span>
                </a>
            </div>
        </div>
    </div>
    
    @yield('content')
    <footer>
        <div class="footer__info">
            <div class="footer__info-content">
                <h4>Về FoodShop</h4>
                <p>FoodShop là nơi cung cấp những món ăn ngon, đa dạng và chất lượng. Với phương châm "Hương vị Việt Nam - Chất lượng quốc tế", chúng tôi cam kết mang đến những trải nghiệm ẩm thực tuyệt vời nhất cho khách hàng. Hãy để FoodShop đồng hành cùng bữa ăn của bạn!</p>
            </div>

            <div class="footer__info-content">
                <h4>Danh mục</h4>
                <p><a href="#spnb">Sản phẩm nổi bật</a></p>
                <p><a href="#spmoi">Sản phẩm mới</a></p>
                <p><a href="#xephang">Xếp hạng cao</a></p>
                <p><a href="{{route('viewAll')}}">Tất cả sản phẩm</a></p>
            </div>
            <div class="footer__info-content">
                <h4>Liên hệ</h4>
                <p><i class="fas fa-map-marker-alt"></i> Địa chỉ: Hòa Khánh Bắc, Liên Chiểu, Đà Nẵng</p>
                <p><i class="fas fa-envelope"></i> Email: foodshop@gmail.com</p>
                <p><i class="fas fa-phone"></i> Sđt: 0779533775</p>
            </div>

            <div class="footer__info-content">
                <h4>Theo dõi chúng tôi</h4>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3833.5407648565492!2d108.14437087489493!3d16.089303438900682!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x314218cbbae2cc27%3A0xccfc5f2cea026e8e!2zUGhhbiBWxINuIMSQ4buLbmgsIEjDsmEgS2jDoW5oIELhuq9jLCBMacOqbiBDaGnhu4N1LCDEkMOgIE7hurVuZyA1NTAwMDAsIFZp4buHdCBOYW0!5e0!3m2!1svi!2s!4v1731570035853!5m2!1svi!2s" width="90%" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                <div class="footer__social">
                    <a href="https://www.facebook.com/nguyen.huy.615562" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://github.com/ColorlibHQ/AdminLTE/releases"><i class="fab fa-github"></i></a>
                    <a href="https://discord.com/channels/@me"><i class="fab fa-discord"></i></a>
                </div>
            </div>

        </div>
    </footer>
    <div class="go-to-top"><i class="fas fa-chevron-up"></i></div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <script type="text/javascript" src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-b5b4AE7ZfO7Luy1ept1Wo2h0LS2okAxq45b2XnF5JaZePnvf1pEWK22l6DgOwXa" crossorigin="anonymous"></script>
     <!-- <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script> 

    <script>
        //Slider using Slick
        $(document).ready(function() {
            $('.post-wrapper').slick({
                slidesToScroll: 1,
                autoplay: true,
                arrows: true,
                dots: true,
                autoplaySpeed: 4000,
                prevArrow: $('.prev'),
                nextArrow: $('.next'),
                appendDots: $(".dot"),
            });


            // Slick multiple carousel
            $('.post-wrapper2').each(function() {
                $(this).slick({
                    slidesToShow: 5,
                    slidesToScroll: 1,
                    autoplay: true,
                    autoplaySpeed: 1000,
                    prevArrow: $(this).closest('.post-slider2').find('.prev2'),
                    nextArrow: $(this).closest('.post-slider2').find('.next2'),
                    responsive: [{
                            breakpoint: 1024,
                            settings: {
                                slidesToShow: 4,
                                slidesToScroll: 3,
                                infinite: true,
                            }
                        },
                        {
                            breakpoint: 600,
                            settings: {
                                slidesToShow: 3,
                                slidesToScroll: 2
                            }
                        },
                        {
                            breakpoint: 480,
                            settings: {
                                slidesToShow: 2,
                                slidesToScroll: 1
                            }
                        }
                    ]
                });
            });
            
            // Go to top functionality
            $('.go-to-top').click(function() {
                $('html, body').animate({scrollTop: 0}, 800);
            });
            
            // Show/hide go to top button
            $(window).scroll(function() {
                if ($(this).scrollTop() > 300) {
                    $('.go-to-top').fadeIn();
                } else {
                    $('.go-to-top').fadeOut();
                }
            });
        });
        
        // Category change function
        function changeCategory(url) {
            if (url) {
                window.location.href = url;
            }
        }
    </script>
    <script src="{{ asset('frontend/script/script.js') }}"></script>
    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v10.0"></script>

</body>
</html>