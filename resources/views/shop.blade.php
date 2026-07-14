@include('header')
 {{-- [Font Awosome] --}}
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
 integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
 crossorigin="anonymous" referrerpolicy="no-referrer" />
 <main>
<div class="slider-area ">
    <div class="single-slider slider-height2 d-flex align-items-center">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="hero-cap text-center">
                        <h2>Watch Shop</h2>
                    </div>
                </div>
            </div>
        </div>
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

