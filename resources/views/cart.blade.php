@include('header')
  {{-- [Font Awosome] --}}
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
  integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
  crossorigin="anonymous" referrerpolicy="no-referrer" />
  <div class="slider-area ">
    <div class="single-slider slider-height2 d-flex align-items-center">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="hero-cap text-center">
                        <h2>Cart List</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<section>
<br>
<br>
    <div class="container">
        <h1>Shopping Cart</h1>
        <hr>

        <div class="row justify-content-between">
            <div class="col-9">
                <table class="table table-striped">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th>
                                Name
                            </th>
                            <th>
                                Price
                            </th>
                            <th>
                                Pic
                            </th>
                            <th>
                                Quantity
                            </th>
                            <th>
                                Total
                            </th>
                            <th>
                                Remove
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        
                        @if(count($data) > 0)
                        @foreach ($data as $item)
                            <tr>
                                <td>{{ $item->pname }}</td>
                                <td>{{ $item->price }}</td>
                                <td><img src="{{ $item->ppic }}" height="80" width="80" /></td>
                                <td>
                                    <div class="d-inline">
                                        <a href="/minus/{{ $item->_id }}" class="text-dark mx-4 d-inline"><i class="fa-solid fa-minus"></i></a>
                                        {{$item->qty}}
                                        <a href="/plus/{{ $item->_id }}" class="text-dark mx-4 d-inline"><i class="fa-solid fa-plus"></i></a>
                                    </div>
                                </td>
                                <td>{{ $item->total }}</td>
                                <td><a href="/remove/{{ $item->_id }}" class="btn btn-danger">Remove</a></td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6" class="text-center">Your cart is empty.</td>
                        </tr>
                    @endif                    
                    </tbody>
                </table>
            </div>

            <div class="col-2">
                <div class="card">

                    <div class="card-body">
                        <h4 class="card-title">Address</h4>
                        <p class="card-text">{{ $address }}</p>
                    </div>
                </div>

                <div class="card mt-3">

                    <div class="card-body">
                        <p>*only COD Avaliable</p>
                        <h4 class="card-title">Total</h4>
                        <p class="card-text">₹ {{ $total }}</p>
                    </div>
                </div>
                @if(count($data) > 0)
                <a href="/confirm" class="btn btn-success my-3">Confirm Order</a>
                @endif
            </div>


        </div>
    </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if (Session::has('success'))
    
<script>
    Swal.fire({
        title: "Thank You!",
        text: "Order placed successfully!!!",
        imageUrl: "https://cdn.dribbble.com/users/583807/screenshots/5187139/v5.gif",
        imageWidth: 400,
        imageHeight: 200,
        imageAlt: "Custom image"
    });

</script>
@endif

@include('footer')