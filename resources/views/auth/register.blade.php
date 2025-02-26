<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register|E-OSUSU</title>
    <link rel="stylesheet" href="{{ asset('authcss/css/style.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" integrity="sha512-jnSuA4Ss2PkkikSOLtYs8BlYIeeIK1h99ty4YfvRPAlzr377vr3CXDb7sb7eEEBYjDtcYj+AjBH3FLv5uSJuXg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <div style="display: flex; justify-content: center; margin-top: 5rem; text-align: center;" class="container">
        <div class="p-1">
            <div class="pb-2">
                <h4 class=""><span class="first-txt">Registration Form</span></h4>
            </div>
            <div>
                <h5 style="font-size: 16px;">Please fill out this form with the required information</h5>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-center">
        <form action="{{route('register')}}" method="POST">
            @csrf {{-- CSRF Token to prevent "Page Expired" error --}}

            {{-- validation errors --}}
            @if ($errors->any())
                <ul class="alert alert-danger p-3">
                    @foreach ($errors->all() as $error )
                        <p class="mb-0 text-danger">{{ $error}}</p>
                    @endforeach
                </ul>
            @endif

            <div class="mb-3 ">
                <label for="name" class="form-label">Name</label>
                <input type="text" name="name" class="form-control" id="exampleInputEmail1" placeholder="Enter your lastname" required value="{{ old('name')}}">
            </div>

            <div class="mb-3 ">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control"  placeholder="Enter a valid email address" required value="{{ old('email')}}">
            </div>

            <div class="mb-3 col-12">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" class="form-control"  placeholder="Enter your password" required>
            </div>

            <div class="mb-3 col-12">
                <label for="password_confirm" class="form-label">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control"  placeholder="Enter to confirm password" required>
            </div>

            {{-- register button --}}
            <div class="mt-4 d-flex justify-content-center">
                <div class="con-btn forgot text-center">
                    <button type="submit" class="btn text-white"  style="padding-left: 4rem; padding-right: 4rem;">
                        Register
                    </button>
                </div>
            </div>

            <div class="linn mt-4" >
                Already have an account?<a href="{{route ('show.login')}}"> Login here!</a>
            </div>
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js" integrity="sha512-ykZ1QQr0Jy/4ZkvKuqWn4iF3lqPZyij9iRv6sGqLRdTPkY69YX6+7wvVGmsdBbiIfN/8OdsI7HABjvEok6ZopQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</body>
</html>
