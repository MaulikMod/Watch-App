<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>TimeZone</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="manifest" href="site.webmanifest">
    <link rel="shortcut icon" type="image/x-icon" href="/asset/img/favicon.ico">

    <!-- CSS here -->
    <link rel="stylesheet" href="/asset/css/bootstrap.min.css">
    <link rel="stylesheet" href="/asset/css/owl.carousel.min.css">
    <link rel="stylesheet" href="/asset/css/flaticon.css">
    <link rel="stylesheet" href="/asset/css/slicknav.css">
    <link rel="stylesheet" href="/asset/css/animate.min.css">
    <link rel="stylesheet" href="/asset/css/magnific-popup.css">
    <link rel="stylesheet" href="/asset/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="/asset/css/themify-icons.css">
    <link rel="stylesheet" href="/asset/css/slick.css">
    <link rel="stylesheet" href="/asset/css/nice-select.css">
    <link rel="stylesheet" href="/asset/css/style.css">
</head>

<body>
    <!--? Preloader Start -->
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="preloader-circle"></div>
                <div class="preloader-img pere-text">
                    <img src="/asset/img/logo/logo.png" alt="">
                </div>
            </div>
        </div>
    </div>
    <!-- Preloader Start -->
    <header>
        <!-- Header Start -->
        <div class="header-area">
            <div class="main-header header-sticky">
                <div class="container-fluid">
                    <div class="menu-wrapper">
                        <!-- Logo -->
                        <div class="logo">
                            <a href="index.html"><img src="/asset/img/logo/logo.png" alt=""></a>
                        </div>
                        <!-- Main-menu -->
                        <div class="main-menu d-none d-lg-block">
                            <nav>
                                <ul id="navigation">
                                    <li><a href="/">Home</a></li>
                                    <li><a href="/shop">shop</a></li>
                                    <li><a href="/about">about</a></li>
                                    {{-- <li class="hot"><a href="#">Latest</a>
                                        <ul class="submenu">
                                            <li><a href="shop.html"> Product list</a></li>
                                            <li><a href="product_details.html"> Product Details</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="blog.html">Blog</a>
                                        <ul class="submenu">
                                            <li><a href="blog.html">Blog</a></li>
                                            <li><a href="blog-details.html">Blog Details</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="#">Pages</a>
                                        <ul class="submenu">
                                            <li><a href="login.html">Login</a></li>
                                            
                                            <li><a href="elements.html">Element</a></li>
                                            <li><a href="confirmation.html">Confirmation</a></li>
                                            <li><a href="checkout.html">Product Checkout</a></li>
                                        </ul>
                                    </li> --}}
                                    <li><a href="/contact">Contact</a></li>
                                    @if (session()->has('user'))
                                        <li class="nav-item">
                                            <a class="nav-link" href="/login">
                                                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <p>Hi, {{ session('user')->username }}!</p>
                                        </li>
                                    @else
                                        <li class="nav-item">
                                            <a class="nav-link" href="/login">
                                                <i class="fa-solid fa-user"></i> Login
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                        <!-- Header Right -->
                        <div class="header-right">
                            <form action="/search" method="POST">
                                @csrf
                                <ul>

                                    <input class="form-control me-2" type="search" placeholder="Search"
                                        aria-label="Search" name="search">&nbsp;

                                    <button style="border: none; background-color: white">
                                        <span class="flaticon-search"></span>

                                    </button>
                                    <li>
                                        <div class="nav-search">
                                        </div>
                                    </li>

                                    <li> <a href="/login"><span class="flaticon-user"></span></a></li>

                                    <li><a href="/cart"><span class="flaticon-shopping-cart"></span></a> </li>
                                </ul>
                            </form>
                        </div>
                    </div>
                    <!-- Mobile Menu -->
                    <div class="col-12">
                        <div class="mobile_menu d-block d-lg-none"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Header End -->
    </header>
