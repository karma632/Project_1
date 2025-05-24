<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register|E-OSUSU</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('authcss/css/style.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" integrity="sha512-jnSuA4Ss2PkkikSOLtYs8BlYIeeIK1h99ty4YfvRPAlzr377vr3CXDb7sb7eEEBYjDtcYj+AjBH3FLv5uSJuXg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <div class="container py-5">
        <div class="row align-items-center justify-content-center">

          <!-- Form on the Left -->
          <div class="col-lg-5 col-md-8 mb-4 mb-lg-0">
            <div class="logform2 shadow p-4">
              <form action="{{route('register')}}" method="POST" class="pt-3 text-muted">
                @csrf {{-- CSRF Token to prevent "Page Expired" error --}}

            {{-- validation errors --}}
                @if ($errors->any())
                    <ul class="alert alert-danger p-3">
                        @foreach ($errors->all() as $error )
                            <p class="mb-0 text-danger">{{ $error}}</p>
                        @endforeach
                    </ul>
                @endif

              <div class="uptxt">
                  <h1 class="fw-bold fs-4 text-center pb-4">Start your Contribution journey</h1>
              </div>

              <div class="form-floating mb-3">
                  <input type="text"  id="floatingText" name="name" class="form-control" placeholder="Fullname" required value="{{ old('name')}}" />
                  <label for="floatingInput">Full Name</label>
              </div>
              <div class="form-floating mb-3">
                  <input type="email"  id="floatingInput" name="email" class="form-control"  placeholder="Email address" required value="{{ old('email')}}" />
                  <label for="floatingInput">Email address</label>
              </div>
              <div class="form-floating mb-3">
                  <input type="password" id="floatingPassword" name="password" class="form-control"  placeholder="Password" required />
                  <label for="floatingPassword">Password</label>
              </div>
              <div class="form-floating mb-3">
                  <input type="password" class="form-control" id="floatingPassword" placeholder="Confirm Password" name="password_confirmation" class="form-control" required />
                  <label for="floatingPassword">Confirm Password</label>
              </div>




                <div class="d-flex justify-content-between align-items-center mb-3 riri">
                  <a href="{{route ('show.login')}}"><small>Got an account<span class=""> Sign in</span></small></a>
                  <button type="submit" class="signbtn">Sign Up</button>
                </div>
              </form>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap text-center text-md-start">
              <p class="mb-2 mb-md-0">Trouble signing up? <a href="#" class="">Chat with us</a></p>
              <p class="mb-0">
                <a href="#" class="text-muted">Privacy</a> |
                <a href="#" class="text-muted">Terms</a>
              </p>
            </div>
          </div>

          <!-- Text on the Right -->
          <div class="col-lg-6 ms-4 d-none d-lg-block">
              <div class="text-end regtxt">
                  <img src= "{{ asset('assets/images/logoooooo-removebg-preview.png') }}" alt="logo" style="width: 150px; margin-top: -100px;">
                  <h1 class="fw-bold">Powering progress, together.</h1>
                  <h2 class="fs-6 text-muted mt-3">
                    This platform makes it so easy to contribute to causes that matter.<br />
                    It's transparent, secure, and built for impact.
                  </h2>
              </div>
              <!-- <div class="text-end icimg">
                  <img src="./assets/images/osusu-reg.avif" alt="">
              </div> -->
          </div>

        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js" integrity="sha512-ykZ1QQr0Jy/4ZkvKuqWn4iF3lqPZyij9iRv6sGqLRdTPkY69YX6+7wvVGmsdBbiIfN/8OdsI7HABjvEok6ZopQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</body>
</html>
