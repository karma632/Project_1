<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login|E-OSUSU</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('authcss/css/style.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" integrity="sha512-jnSuA4Ss2PkkikSOLtYs8BlYIeeIK1h99ty4YfvRPAlzr377vr3CXDb7sb7eEEBYjDtcYj+AjBH3FLv5uSJuXg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body >
    <div class="container py-5 ">


        <div class="row align-items-center justify-content-center">
        <!-- Left Side (Heading) -->
        <div class="col-lg-6 col-md-8 col-12 mb-4 mb-lg-0 sidtxt">
            <img src= "{{ asset('assets/images/logoooooo-removebg-preview.png') }}" alt="logo" style="width: 150px; margin-top: -100px;">

            <h1 class="fw-bold">Ready to Contribute again?</h1>
            <h2 class="fs-4 text-muted"> Sign in to Continue</h2>
        </div>

        <!-- Right Side (Form) -->
        <div class="col-lg-5 col-md-8 col-12">
            <div class="logform shadow rounded p-4 bg-white">
            <form action="{{route('login')}}" method="POST">
                    <!-- {{-- csrf to prevent cross site request forgery --}} -->
                @csrf

                <!-- {{-- validation errors --}} -->
                @if ($errors->any())
                    <ul class="alert alert-danger p-3">
                        @foreach ($errors->all() as $error )
                            <p class="mb-0 text-danger">{{ $error}}</p>
                        @endforeach
                    </ul>
                @endif

                <!-- {{-- success message for  new user registered --}} -->
                @if(session('success'))
                    <div id="AllMessage" class="alert alert-success text-center" style="color:#5E9E28;">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="form-floating mb-3">
                {{-- value old is added to retain the email value when there is a validation error --}}
                <input type="email" id="floatingInput" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="" placeholder="name@example.com"  required value="{{ old('email')}}">
                <label for="floatingInput">Email address</label>
                </div>

                <div class="form-floating mb-3">
                <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password">
                <label for="floatingPassword">Password</label>
                </div>

                <div class="mb-3 text-start">
                <a href="#"><small class="">Forgot Password?</small></a>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3 acctxt">
                <a class="riri" href="{{ route('show.register')}}"><small>New User? <span class="">Create account</span></small></a>
                <button type="submit" class="signbtn">Sign In</button>
                </div>
            </form>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap text-center text-md-start ">
            <p class="mb-2 mb-md-0">Trouble signing in? <a href="#" class="nrn">Chat with us</a></p>
            <p class="mb-0 "><a href="#" class="text-muted">Privacy</a> | <a href="#" class="text-muted">Terms</a></p>
            </div>
        </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js" integrity="sha512-ykZ1QQr0Jy/4ZkvKuqWn4iF3lqPZyij9iRv6sGqLRdTPkY69YX6+7wvVGmsdBbiIfN/8OdsI7HABjvEok6ZopQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

     <!-- {{-- Hide the success message after 2 seconds --}} -->
    <script>
        setTimeout(function() {
            var successMessage = document.getElementById("AllMessage");
            if (successMessage) {
                successMessage.style.display = "none";
            }
        }, 2000);
    </script>
</body>
</html>



