@include('header')
<link rel="stylesheet" href="{{ asset('style.css') }}" />
{{-- [Font Awosome] --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
    integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<div class="pc-container p-5">
    {{--    <div class="row m-5">
        <div class="col-lg-12 col-md-12">
            <div class="ltn__shop-details-inner mb-60">
                <div class="row">
                    <div class="col-md-6">
                        <div class="ltn__shop-details-img-gallery">
                            <div class="ltn__shop-details-large-img">
                                <div class="single-large-img">
                                    <a href="#" data-rel="lightcase:myCollection">
                                        <img id="proimage" src=""  alt="Image">
                                    </a>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="modal-product-info shop-details-info pl-0">
                            <div class="product-ratting">
                                <ul>
                                    <li><a href="#"><i class="fas fa-star"></i></a></li>
                                    <li><a href="#"><i class="fas fa-star"></i></a></li>
                                    <li><a href="#"><i class="fas fa-star"></i></a></li>
                                    <li><a href="#"><i class="fas fa-star-half-alt"></i></a></li>
                                    <li><a href="#"><i class="far fa-star"></i></a></li>
                                    <li class="review-total"> <a href="#"> ( 95 Reviews )</a></li>
                                </ul>
                            </div>
                            <h3>{{$product->product_name}}</h3>
                            <div class="product-price">
                                <span><i class="fa-solid fa-indian-rupee-sign"></i> {{$product->product_price}}</span>
                                <del>{{$product->product_discount}}</del>
                            </div>
                            <div class="modal-product-meta ltn__product-details-menu-1">
                                <ul>
                                    <li>
                                        <strong><b>Glass Material:</b>  {{$product->glass_material}} </strong>

                                        <span class="badge position-static bg-dark rounded-0">SAVE </span>
                                    </li>
                                    <li>
                                        <strong><b>Strap Material:</b>  {{$product->strap_material}} </strong>

                                        <span class="badge position-static bg-dark rounded-0">SAVE </span>
                                    </li>
                                    <li>
                                        <strong><b>Description:</b> {{$product->product_desc}} </strong>

                                    </li>
                                    <li>
                                        <strong><b>Gender:</b>{{$product->gender}}</strong>

                                    </li>
                                    <li>
                                        <strong><b>Category:</b>{{$product->category}} </strong>

                                    </li>
                                    
                                </ul>
                            </div>
                            <div class="ltn__product-details-menu-2">
                                <ul>
                                   
                                    <li>
                                        <a href="#" class="theme-btn-1 btn btn-danger" title="Add to Cart">
                                            <i class="fas fa-shopping-cart"></i>
                                            <span>ADD TO CART</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="ltn__product-details-menu-3">
                                <ul>
                                    <li>
                                        <a href="#" class="" title="Wishlist" data-bs-toggle="modal" data-bs-target="#liton_wishlist_modal">
                                            <i class="far fa-heart"></i>
                                            <span>Add to Wishlist</span>
                                        </a>
                                    </li>
                                    <li>
                                        
                                    </li>
                                </ul>
                            </div>
                            <hr>
                            <div class="ltn__social-media">
                                <ul>
                                    <li>Share:</li>
                                    <li><a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#" title="Twitter"><i class="fab fa-twitter"></i></a></li>
                                    <li><a href="#" title="Linkedin"><i class="fab fa-linkedin"></i></a></li>
                                    <li><a href="#" title="Instagram"><i class="fab fa-instagram"></i></a></li>
                                    
                                </ul>
                            </div>
                            <hr>
                            <div class="ltn__safe-checkout">
                                <h5>Guaranteed Safe Checkout</h5>
                                <img src="/images/11.png" alt="Payment Image">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
       
    --}}
    {{-- <div class="container"> --}}
    <div class="row gx-5">
        <div class="col-lg-6">
            <div class="rounded-4 mb-3 d-flex justify-content-center">
                    <img style="max-width: 100%; max-height: 100vh; margin: auto;" class="rounded-8 fit"
                        src="{{ $product->product_pic }}" />
            
            </div>
            <!-- thumbs-wrap.// -->
            <!-- gallery-wrap .end// -->
        </div>
        <main class="col-lg-6">
            <div class="ps-lg-3">
                <h3 class="title text-dark">
                    {{$product->product_name}}
                </h3>
                
                <div class="mb-3">
                    <span class="h5"><i class="fa-solid fa-indian-rupee-sign"></i> {{$product->product_price}}</span>
                    <del>&nbsp;{{$product->product_discount}}</del>
                </div>

                <div class="d-flex flex-row my-3">
                    <div class="text-warning mb-1 me-2">
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                        <span class="ms-1">
                            4.5
                        </span>
                    </div>
                    <span class="text-muted"><i class="fas fa-shopping-basket fa-sm mx-1"></i>154 orders</span>
                    <span class="text-success ms-2">&nbsp;In stock</span>
                </div>

                
                <div class="row">
                    <dt class="col-3">Glass Material:</dt>
                    <dd class="col-9"> {{$product->glass_material}}</dd>

                    <dt class="col-3">Starp Material:</dt>
                    <dd class="col-9">{{$product->strap_material}}</dd>

                    <dt class="col-3">Description:</dt>
                    <dd class="col-9">{{$product->product_desc}} </dd>

                    <dt class="col-3">Gender:</dt>
                    <dd class="col-9">{{$product->gender}}</dd>

                    <dt class="col-3">Category:</dt>
                    <dd class="col-9">{{$product->category}} </dd>

                    
                </div>

                <hr />


               
                <a href="/addcart/{{$product->_id}}" class="btn btn-primary shadow-0"> <i class="me-1 fa fa-shopping-basket"></i> Add to
                    cart </a>
                    @if (Session::has('success'))
                                <div class="alert alert-primary" role="alert">
                                        {{Session::get('success')}}
                                </div>
                                @endif
                
            </div>
        </main>
    </div>
    {{-- </div> --}}

</div>
</div>

@include('footer')
