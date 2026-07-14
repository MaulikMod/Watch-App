@include('header')
 {{-- [Font Awosome] --}}
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
 integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
 crossorigin="anonymous" referrerpolicy="no-referrer" />
 <main>
    <!--? slider Area Start -->
    <div class="slider-area ">
        <div class="slider-active">
            <!-- Single Slider -->
            <div class="single-slider slider-height d-flex align-items-center slide-bg">
                <div class="container">
                    <div class="row justify-content-between align-items-center">
                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-8">
                            <div class="hero__caption">
                                <h1 data-animation="fadeInLeft" data-delay=".4s" data-duration="2000ms">Select Your New Perfect Style</h1>
                                <p data-animation="fadeInLeft" data-delay=".7s" data-duration="2000ms">Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat is aute irure.</p>
                                <!-- Hero-btn -->
                                <div class="hero__btn" data-animation="fadeInLeft" data-delay=".8s" data-duration="2000ms">
                                    <a href="industries.html" class="btn hero-btn">Shop Now</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-4 d-none d-sm-block">
                            <div class="hero__img" data-animation="bounceIn" data-delay=".4s">
                                <img src="/asset/img/hero/watch.png" alt="" class=" heartbeat">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- slider Area End-->
    <!-- ? New Product Start -->
    <section class="new-product-area section-padding30">
<div class="container">
    <h1>Categories</h1>
    <div class="row">

        @foreach ($cats as $item)
            <div class="col-3">
                <div class="card">
                    <img class="card-img-top" height="250px" src="{{ $item->category_pic }}" alt="Title" />
                    <div class="card-body">
                        <h4 class="card-title">{{ $item->category_name }}</h4>
                        <a href="/shop1/{{ $item->category_name }}" class="btn btn-warning">Show More...</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>

<br>

<div class="container">
    <h1>Discover Our Offerings</h1>
    <div class="row">
        @foreach ($prods as $item)
            <div class="col-3">
                <div class="card">
                    <img class="card-img-top" height="250px" src="{{ $item->product_pic }}" alt="Title" />
                    <div class="card-body">
                        <h4 class="card-title">{{$item->product_name}}</h4>
                        <h4 class="card-text text-danger"><i class="fa-solid fa-indian-rupee-sign"></i> {{$item->product_price}}</h4>
                    </div>
                    <div class="card-footer">
                        <a href="/more/{{$item->_id}}" class="btn btn-info">Details</a>
                    </div>
                </div>
                <br>
            </div>
            
        @endforeach
    </div>
</div>
@include('footer')
