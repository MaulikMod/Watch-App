@include('adminheader')
<div class="pc-container p-5">
    {{-- [Font Awosome] --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <div class="card m-5" style="width: 50%">
        <img class="card-img-top"  src="{{ $product->product_pic }}" alt="Title" />
        <div class="card-body"  >
            <h4 class="card-title">Name: {{ $product->product_name }}</h4>
            <p class="card-text">Description: {{ $product->product_desc }}</p>
            <p class="card-text">Discount: {{ $product->product_discount }}</p>
            <p class="card-text">Price: {{ $product->product_price }}</p>
            <p class="card-text">Glass Material: {{ $product->glass_material }}</p>
            <p class="card-text">Starp Material: {{ $product->strap_material }}</p>
            <p class="card-text">Warranty Period: {{ $product->warranty_period }}</p>
            <p class="card-text">Gender: {{ $product->gender }}</p>
            <p class="card-text">Category: {{ $product->category }}</p>

        </div>

    </div>
    <a href="/product" class="btn btn-primary m-5 mt-2"><i class="fa-solid fa-arrow-right-from-bracket"></i></a>
</div>
@include('adminfooter')
