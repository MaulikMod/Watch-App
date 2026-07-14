{{-- @include('adminheader')
<div class="pc-container">
    <h1 class="text-center">Update Product</h1>
    <hr>

    <div class="row justify-content-center">
        <div class="col-8">
            <form action="{{ route('product.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="" class="form-label">Name</label>
                    <input type="text" class="form-control" name="product_name" id=""
                        aria-describedby="helpId" placeholder="" value="{{$product->product_name}}"/>

                    <span class="text-danger">
                        @error('product_name')
                            {{ $message }}
                        @enderror
                    </span>
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Description</label>
                    <input type="text" class="form-control" name="product_desc" id=""
                        aria-describedby="helpId" placeholder="" value="{{$product->product_desc}}"/>

                    <span class="text-danger">
                        @error('product_desc')
                            {{ $message }}
                        @enderror
                    </span>
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Discount</label>
                    <input type="text" class="form-control" name="product_discount" id="" aria-describedby="helpId"
                        placeholder="" value="{{$product->product_discount}}"/>

                    <span class="text-danger">
                        @error('product_discount')
                            {{ $message }}
                        @enderror
                    </span>
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Price</label>
                    <input type="text" class="form-control" name="product_price" id="" aria-describedby="helpId"
                        placeholder="" value="{{$product->product_price}}"/>

                    <span class="text-danger">
                        @error('product_price')
                            {{ $message }}
                        @enderror
                    </span>
                </div>


                <div class="mb-3">
                    <label for="" class="form-label">Pic</label>
                    <input type="file" class="form-control" name="product_pic" id=""
                        aria-describedby="helpId" placeholder="" />

                    <span class="text-danger">
                        @error('product_pic')
                            {{ $message }}
                        @enderror
                    </span>
                </div>


                <div class="mb-3">
                    <label for="" class="form-label">Glass Material</label>
                    <input type="text" class="form-control" name="glass_material" id="" aria-describedby="helpId"
                        placeholder="" value="{{$product->glass_material}}"/>

                    <span class="text-danger">
                        @error('glass_material')
                            {{ $message }}
                        @enderror
                    </span>
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Strap Material</label>
                    <input type="text" class="form-control" name="strap_material" id="" aria-describedby="helpId"
                        placeholder="" value="{{$product->strap_material}}"/>

                    <span class="text-danger">
                        @error('strap_material')
                            {{ $message }}
                        @enderror
                    </span>
                </div>


                <div class="mb-3">
                    <label for="" class="form-label">Warranty Period</label>
                    <input type="text" class="form-control" name="warranty_period" id=""
                        aria-describedby="helpId" placeholder="" value="{{$product->warranty_period}}"/>

                    <span class="text-danger">
                        @error('warranty_period')
                            {{ $message }}
                        @enderror
                    </span>
                </div>


                <div class="mb-3">
                    <label for="" class="form-label">Gender</label>
                    <select name="gender" id="" class="form-control">
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="unisex">Unisex</option>
                    </select>

                    <span class="text-danger">
                        @error('gender')
                            {{ $message }}
                        @enderror
                    </span>
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Category</label>
                    <select name="category" id="" class="form-control">
                        @foreach ($categories as $item)
                            <option value="{{$item->cateory_name}}">{{$item->category_name}}</option>
                        @endforeach
                    </select>

                    <span class="text-danger">
                        @error('category')
                            {{ $message }}
                        @enderror
                    </span>
                </div>

                <div class="mb-3">

                    <button type="submit" class="btn btn-danger">Update</button>
                </div>


            </form>

        </div>
    </div>
</div>
@include('adminfooter') --}}


@include('adminheader')
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.4/dist/sweetalert2.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
    integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<div class="pc-container">
    <div class="container m-2">
<h1 class="text-center">Update Product</h1>
<hr>

<div class="row justify-content-center">
    <div class="col-8">
<form action="{{ route('product.update',$product->_id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('put')
    <div class="mb-3">
        <label for="" class="form-label">Name</label>
        <input type="text" class="form-control" name="product_name" value="{{$product->product_name}}" id="" aria-describedby="helpId"
            placeholder="" />

        <span class="text-danger">
            @error('product_name')
                {{ $message }}
            @enderror
        </span>
    </div>

    <div class="mb-3">
        <label for="" class="form-label">Description</label>
        <input type="text" class="form-control" name="product_desc" id=""
            aria-describedby="helpId" placeholder="" value="{{$product->product_desc}}"/>

        <span class="text-danger">
            @error('product_desc')
                {{ $message }}
            @enderror
        </span>
    </div>

    <div class="mb-3">
        <label for="" class="form-label">Discount</label>
        <input type="text" class="form-control" name="product_discount" id="" aria-describedby="helpId"
            placeholder="" value="{{$product->product_discount}}"/>

        <span class="text-danger">
            @error('product_discount')
                {{ $message }}
            @enderror
        </span>
    </div>

    <div class="mb-3">
        <label for="" class="form-label">Price</label>
        <input type="text" class="form-control" name="product_price" id="" aria-describedby="helpId"
            placeholder="" value="{{$product->product_price}}"/>

        <span class="text-danger">
            @error('product_price')
                {{ $message }}
            @enderror
        </span>
    </div>


    <div class="mb-3">
        <label for="" class="form-label">Pic</label>
        <input type="file" class="form-control" name="product_pic" id=""
            aria-describedby="helpId" placeholder="" />

        <span class="text-danger">
            @error('product_pic')
                {{ $message }}
            @enderror
        </span>
    </div>


    <div class="mb-3">
        <label for="" class="form-label">Glass Material</label>
        <input type="text" class="form-control" name="glass_material" id="" aria-describedby="helpId"
            placeholder="" value="{{$product->glass_material}}"/>

        <span class="text-danger">
            @error('glass_material')
                {{ $message }}
            @enderror
        </span>
    </div>

    <div class="mb-3">
        <label for="" class="form-label">Strap Material</label>
        <input type="text" class="form-control" name="strap_material" id="" aria-describedby="helpId"
            placeholder="" value="{{$product->strap_material}}"/>

        <span class="text-danger">
            @error('strap_material')
                {{ $message }}
            @enderror
        </span>
    </div>


    <div class="mb-3">
        <label for="" class="form-label">Warranty Period</label>
        <input type="text" class="form-control" name="warranty_period" id=""
            aria-describedby="helpId" placeholder="" value="{{$product->warranty_period}}"/>

        <span class="text-danger">
            @error('warranty_period')
                {{ $message }}
            @enderror
        </span>
    </div>


    <div class="mb-3">
        <label for="" class="form-label">Gender</label>
        <select name="gender" id="" class="form-control">
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Unisex">Unisex</option>
        </select>

        <span class="text-danger">
            @error('gender')
                {{ $message }}
            @enderror
        </span>
    </div>

    <div class="mb-3">
        <label for="" class="form-label">Category</label>
        <select name="category" id="" class="form-control">
            @foreach ($categories as $item)
                <option value="{{$item->category_name}}">{{$item->category_name}}</option>
            @endforeach
        </select>

        <span class="text-danger">
            @error('category')
                {{ $message }}
            @enderror
        </span>
    </div>

    <div class="mb-3">

        <button type="submit" class="btn btn-danger">Update</button>
    </div>

    
</form>
    </div>
</div>
</div>
</div>
@include('adminfooter')