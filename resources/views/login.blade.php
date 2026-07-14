<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css"
        integrity="sha512-dPXYcDub/aeb08c63jRq/k6GaKccl256JQy/AnOq7CAnEZ9FzSL9wSbcZkMp4R26vBsMLFYH4kQ67/bbV8XaCQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="log.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>

    <div class="loginBox">
        <div class="container text-center">
            <form action="/login_user" method="POST">
                @csrf
                <h2 style="margin-top: 10%; color: bisque;">Sign In Now</h2>
                <div style="margin-left: 15%;">
                    <div class="input-group my-3" style="width: 300px;">
                        <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-user"></i></span>
                        <input type="text" class="form-control" name="username" placeholder="Username"
                            aria-label="Username" aria-describedby="basic-addon1">
                    </div>
                    <div class="input-group my-3" style="width: 300px;">
                        <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" class="form-control" name="password" placeholder="Password"
                            aria-label="Possword" aria-describedby="basic-addon1">
                    </div>
                    {{-- <div class="input-group my-3" style="width: 300px;">
                    <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-lock"></i></span>
                    <input type="text" class="form-control" placeholder="Confirm Password" aria-label="Confirm Possword"
                        aria-describedby="basic-addon1">
                </div>
                <div class="input-group my-3" style="width: 300px;">
                    <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-envelope"></i></span>
                    <input type="text" class="form-control" placeholder="Email" aria-label="Email" aria-describedby="basic-addon1">
                </div>
                <div class="input-group my-3" style="width: 300px;">
                    <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-phone"></i></span>
                    <input type="text" class="form-control" placeholder="Mobile No" aria-label="Mobile No"
                        aria-describedby="basic-addon1">
                </div> --}}
                    <div class="d-grid gap-1" style="width: 300px;">
                        <button type="submit" class="btn btn-outline-light mt-3">Log In</button>
                    </div>
                    <div class="mt-3" style="margin-right: 15%;">
                        <a href="#" class="text-decoration-none" style="color: white">Forgot Password</a>
                    </div>
                </div>
                <!-- <div class="icon"> -->
                <i class="i1 icon fa-brands fa-instagram me-2"></i>

                <i class="i2 icon fa-brands fa-facebook me-2"></i>

                <i class="i3 icon fa-brands fa-x-twitter me-2"></i>
                <!-- </div> -->
                <div>
                    <p style="color:burlywood;">Don't Have Any Account?
                        <a href="/register" class="text-decoration-none mt-2" style="color: white">Register Now</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.4/dist/sweetalert2.all.min.js"></script>

    @if (Session::get('success'))
        <script>
            Swal.fire({
                icon: "error",
                title: "{{ Session::get('success') }}",
                showConfirmButton: false,
                timer: 2500
            });
        </script>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>


</body>

</html>
