<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login|E-OSUSU</title>
    <link rel="stylesheet" href="{{ asset('authcss/css/style.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" integrity="sha512-jnSuA4Ss2PkkikSOLtYs8BlYIeeIK1h99ty4YfvRPAlzr377vr3CXDb7sb7eEEBYjDtcYj+AjBH3FLv5uSJuXg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <div style="display: flex; justify-content: center; margin-top: 10rem; text-align: center;" class="container">
        <div class="p-1">
            <div class="pb-1">
                <h4 class=""><span class="first-txt"> Login </span></h4>
            </div>
            <div>
                <h5 style="font-size: 20px;">Contributions Made Simple</h5>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-center">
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

            <div class="mb-3 ">
                <label for="email" class="form-label">Email Address</label>
                {{-- value old is added to retain the email value when there is a validation error --}}
                <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="" placeholder="Enter a valid email address" required value="{{ old('email')}}" >

            </div>

            <div class="mb-3 col-12">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" id="exampleInputPassword1" placeholder="Enter your password" required>
            </div>

            {{-- Login button --}}
            <div class="mt-4 d-flex justify-content-center">
                <div class="con-btn forgot text-center">
                    <button type="submit" class="btn text-white" style="padding-left: 4rem; padding-right: 4rem;">
                        Login
                    </button>
                </div>
            </div>

            <div class="linn mt-4 text-center" >
                Don't have an account? <a href="{{ route('show.register')}}">Sign Up</a>
            </div>
        </form>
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
