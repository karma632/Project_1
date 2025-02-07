<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-OSUSU | Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="shortcut icon" href="{{ asset('assets/images/payyble_.svg')}}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('assets/css/style2.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style-3.css') }} ">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- big screen side nav -->
            <div class="col-lg-3 green-border d-none d-lg-block d-md-none ">
                <div class="fix-nav">
                    <div>
                        <div class="payable-image">
                            <img src="{{ asset('assets/images/payyble_.svg') }}" alt="">
                        </div>

                    </div>
                    <div class="dashboard-list d-none d-lg-block">
                        <ul class="list-unstyled">
                            <li class="py-3 icon-s">
                                <a href="./dash.html" class="icon-a">
                                    <i class="fas fa-grip px-4"></i> Dashboard
                                </a>
                            </li>
                            <li class="py-3 icon-s">
                                <a href="" class="icon-a">
                                    <i class="fas fa-wallet px-4"></i>
                                    Circle
                                </a>
                            </li>
                            <li class="py-3 icon-s">
                                <a href="./tranx.html" class="icon-a">
                                    <i class="fas fa-arrow-right-arrow-left px-4"></i>
                                    Transactions
                                </a>
                            </li>
                            <li class="py-3 icon-s">
                                <a href="" class="icon-a d-flex justify-content-between">
                                    <div class="icon-s1"><i class="fas fa-piggy-bank px-4"></i>Deposit</div>
                                </a>
                            </li>
                            <li class="py-3 icon-s">
                                <a href="" class="icon-a d-flex justify-content-between">
                                    <div><i class="fas fa-money-bill-transfer px-4"></i>Transfer</div>
                                </a>
                            </li>
                            <li class="py-3 icon-s">
                                <a href="" class="icon-a d-flex justify-content-between">
                                    <div>
                                        <i class="fas fa-user px-4"></i>
                                        My Account
                                    </div>
                                </a>
                            </li>
                            <button class="my-5 mx-4 logout-btn" type="button" data-bs-toggle="modal" data-bs-target="#logoutModal">
                                <i class="fas fa-arrow-right-from-bracket px-1 "></i>
                                Logout
                            </button>
                        </ul>
                    </div>
                </div>
            </div>
            {{-- side nav bar --}}
            <div class="d-lg-none">
                <div class="dashboard-img d-lg-none mt-4">
                    <div>
                        <img src="{{ asset('assets/images/payyble_.svg') }}" alt="">
                    </div>
                    <div class="d-lg-none d-block right-modal">
                        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                            <span class="r-btn"><img src="./assets/images/Vector (2).svg" alt=""></span>
                        </button>
                        <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
                          <div class="offcanvas-header">
                            <h5 class="offcanvas-title" id="offcanvasNavbarLabel"><img src="./assets/images/payyble_.svg" alt=""></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                          </div>
                          <div class="offcanvas-body">
                            <ul class="list-unstyled">
                                <li class="py-3 icon-s">
                                    <a href="./dash.html" class="icon-a">
                                        <i class="fas fa-grip px-4"></i> Dashboard
                                    </a>
                                </li>
                                <li class="py-3 icon-s">
                                    <a href="" class="icon-a">
                                        <i class="fas fa-wallet px-4"></i>
                                        Circle
                                    </a>
                                </li>
                                <li class="py-3 icon-s">
                                    <a href="./tranx.html" class="icon-a">
                                        <i class="fas fa-arrow-right-arrow-left px-4"></i>
                                        Transactions
                                    </a>
                                </li>
                                <li class="py-3 icon-s">
                                    <a href="" class="icon-a d-flex justify-content-between">
                                        <div class="icon-s1"><i class="fas fa-piggy-bank px-4"></i>Deposit</div>
                                    </a>
                                </li>
                                <li class="py-3 icon-s">
                                    <a href="" class="icon-a d-flex justify-content-between">
                                        <div><i class="fas fa-money-bill-transfer px-4"></i>Transfer</div>
                                    </a>
                                </li>
                                <li class="py-3 icon-s">
                                    <a href="" class="icon-a d-flex justify-content-between">
                                        <div>
                                            <i class="fas fa-user px-4"></i>
                                            My Account
                                        </div>
                                    </a>
                                </li>
                                <button class="my-5 mx-4 logout-btn" type="button" data-bs-toggle="modal" data-bs-target="#logoutModal">>
                                    <i class="fas fa-arrow-right-from-bracket px-1"></i>
                                    Logout
                                </button>
                            </ul>
                          </div>
                        </div>

                    </div>

                </div>
            </div>
            <div class="col-lg-9 ps-0 pe-0 down-main">
                {{-- header section --}}
                <div class="d-none d-lg-block fix-top">
                    <div class="d-flex justify-content-around align-items-center pt-3">
                        <div>
                            <h6 class="mb-0">Hi {{ Auth::user()->name }},</h6>
                            <h2>Welcome Back</h2>
                        </div>
                        <div class="mt-2 searc-btn d-flex align-items-center gap-3">
                            <img src="./assets/images/search.svg" alt="">
                           <input type="text" placeholder="Search everything">
                        </div>
                        <div class="bell-circ shadow">
                            <a href="./notification.html" class="text-decoration-none text-black">
                                <i class="fas fa-bell position-relative fs-3">
                                    <span class="position-absolute top-0 start-100 translate-middle p-2 bg-success border border-light rounded-circle"></span>
                                </i>
                            </a>
                        </div>
                        <div class="d-flex pt-3">
                            <div>
                                <img src="./assets/images/Ellipse 31.svg" alt="" width="50px" class="px-1">
                            </div>
                            <div>
                                <h6 class="mb-0">{{ Auth::user()->name }}</h6>
                            </div>
                            <div>
                                <!-- Top split danger button -->
                                <div class="btn-group">
                                    <a href="" class="text-decoration-none text-black" type="button" class="dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-angle-down px-2 pt-3"></i>
                                    </a>
                                    </button>
                                    <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-gear pe-3"></i> Settings</a></li>
                                    <li><a class="dropdown-item" href=""><i class="fas fa-user pe-3"></i> My Profile</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item text-danger " data-bs-toggle="modal" data-bs-target="#logoutModal" href="#"><i class="fas fa-arrow-right-from-bracket text-danger pe-3"></i> Logout</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Top section of the mobile view -->
                <div class="d-flex justify-content-between align-items-center mt-4 d-lg-none container">
                    <div class="ps-1">
                        <p class="mb-1 top-text">Hi {{ Auth::user()->name }},</p>
                        <h1 class="sec-text">Welcome Back</h1>
                    </div>
                    <div class="d-flex align-items-center gap-4">
                        <div class="bell-circ shadow">
                            <a href="./notification.html">
                                <i class="fas fa-bell position-relative ">
                                    <span class="position-absolute top-0 start-100 translate-middle p-2 bg-success border border-light rounded-circle">
                                        <span class="visually-hidden">New alerts</span>
                                      </span>
                                </i>
                            </a>
                        </div>
                        <div >
                            <img src="./assets/images/Ellipse 32.svg" alt="">
                        </div>
                    </div>
                </div>
                <div class="d-lg-block green-dark1">
                    <hr class="green-dark mt-0">
                </div>
               <div class="container cont-top">
                    <!-- Search Button -->
                    <div class="mt-2 search-btn d-flex align-items-center gap-3 d-md-none">
                        <img src="./assets/images/search.svg" alt="">
                        <input type="text" placeholder="Search everything">
                    </div>
                    <div class="row">
                        <!-- Balance Side -->
                        <div class="col-lg-6">
                            <div class="mt-3 pb-3 shadow round-sid text-center">
                                <div class="p-3">
                                    <p>Total Balance</p>
                                    <div class="d-flex justify-content-center gap-3 align-items-center">
                                        <h1 class="t-baln">₦2,985.67</h1>
                                        <i class=" sec-show fas fa-eye"></i>
                                    </div>
                                </div>
                            </div>
                                <!-- Balance Card -->
                            <div id="carouselExampleIndicators" class="carousel slide">
                                <div class="carousel-indicators">
                                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
                                </div>
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                    <div class="mt-5">
                                        <div class="pt-2 ps-1">
                                            <p class="ove-txt">Overview</p>
                                        </div>
                                        <div class="mt-2 shadow round-sid bal-card">
                                            <div class="d-flex justify-content-between align-items-center p-2 text-white px-3 pt-4  ms-2">
                                                <p class="wal-text">Wallet Balance</p>
                                                <div class="wal-i">
                                                    <i class="fas fa-wallet text-success"></i>
                                                </div>
                                            </div>

                                            <div class="d-flex align-items-center justify-content-between p-2 text-white px-3 pt-3 ms-2">
                                                <p class="amt-text"><span>₦50,000.<span class="fs-5">00</span></span></p>
                                                <i class="show-icon fas fa-eye ps-1 pb-1"></i>
                                            </div>

                                            <div class="p-3 d-flex gap-4 pt-4 pb-4 ms-2">
                                                <button type="button" class="btn btn-light det-bn text-success">
                                                    <i class="fas fa-file-lines"></i>
                                                    Details
                                                </button>
                                                <button class="mem-bn text-white">
                                                    <i class="fas fa-plus"></i>
                                                    Add Members
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    </div>
                                    <div class="carousel-item">
                                    <div class="mt-5">
                                        <div class="pt-2 ps-1">
                                            <p class="ove-txt">Overview</p>
                                        </div>
                                        <div class="mt-2 shadow round-sid bal-card-2">
                                            <div class="d-flex justify-content-between align-items-center p-2 text-white px-3 pt-4  ms-2">
                                                <p class="wal-text">Wallet Balance</p>
                                                <div class="wal-i">
                                                    <i class="fas fa-wallet text-primary"></i>
                                                </div>
                                            </div>

                                            <div class="d-flex align-items-center justify-content-between p-2 text-white px-3 pt-3 ms-2">
                                                <p class="amt-text"><span>₦50,000. <span class="fs-5">00</span></span></p>
                                                <i class="show-icon fas fa-eye "></i>
                                            </div>

                                            <div class="p-3 d-flex gap-4 pt-4 pb-4 ms-2">
                                                <button type="button" class="btn btn-light det-bn text-primary">
                                                    <i class="fas fa-file-lines"></i>
                                                    Details
                                                </button>
                                                <button class="mem-bn text-white">
                                                    <i class="fas fa-plus"></i>
                                                    Add Members
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    </div>
                                    <div class="carousel-item">
                                    <div class="mt-5">
                                        <div class="pt-2 ps-1">
                                            <p class="ove-txt">Overview</p>
                                        </div>
                                        <div class="mt-2 shadow round-sid bal-card-3">
                                            <div class="d-flex justify-content-between align-items-center p-2 text-white px-3 pt-4  ms-2">
                                                <p class="wal-text">Wallet Balance</p>
                                                <div class="wal-i">
                                                    <i class="fas fa-wallet text-danger"></i>
                                                </div>
                                            </div>

                                            <div class="d-flex align-items-center justify-content-between p-2 text-white px-3 pt-3 ms-2">
                                                <p class="amt-text"><span>₦50,000. <span class="fs-5">00</span></span></p>
                                                <i class="show-icon fas fa-eye "></i>
                                            </div>

                                            <div class="p-3 d-flex gap-4 pt-4 pb-4 ms-2">
                                                <button type="button" class="btn btn-light det-bn text-danger">
                                                    <i class="fas fa-file-lines"></i>
                                                    Details
                                                </button>
                                                <button class="mem-bn text-white">
                                                    <i class="fas fa-plus"></i>
                                                    Add Members
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                        <!-- Quick action card -->
                            <div class="mt-5 shadow round-sid mb-5 pb-3 fs-3 quik-box">
                            <div class="p-2 pt-2 mt-3">
                                <p class="quick-text">Quick Actions</p>
                            </div>
                            <div class="d-flex align-items-center justify-content-around text-center">
                                <div class="bagg-icon">
                                    <i class="fas fa-briefcase bag-icon pb-2 pt-2 p-3"></i>
                                    <p class="under-txt">Data</p>
                                </div>
                                <div class="phone-icon">
                                    <img  class="quicks-icon pb-2 pt-2" src="./assets/images/phone-icon.svg" alt="">
                                    <p class="under-txt">Airtime</p>
                                </div>
                                <div class="tv-icon">
                                    <img class="quick-icon pb-2 pt-2" src="./assets/images/tv-icon.svg" alt="">
                                    <p class="under-txt">Cable TV</p>
                                </div>
                                <div class="ball-icon">
                                    <img class="quick-icon pb-2 pt-2" src="./assets/images/ball-icon.svg" alt="">
                                    <p class="under-txt">Betting</p>
                                </div>
                            </div>
                            </div>
                            <!--Refer Box-->
                            <div class="mb-3 shadow round-sid d-flex align-items-center justify-content-around p-2 pt-3 ref-box text-white ">
                                <div>
                                    <i class="fas fa-people-group ref-icon"></i>
                                </div>
                                <div>
                                    <p class="re-text">Refer a friend and earn up to <br>
                                        ₦1,000 airtime!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Invoice Table -->
                    <div class="mt-5 mb-3 inv-card">
                        <div class="px-1">
                            <div class="pt-3 inv-text">
                            <p>Transactions</p>
                            </div>
                        </div>

                        <div class="table-responsive px-2">
                            <table class="table table-borderless t-main">
                                <thead>
                                    <tr class="green-tb">
                                    <th scope="col">No</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Recipient</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                    <td>#BCS101</td>
                                    <td>Mar 30, 2022</td>
                                    <td>John Doe</td>
                                    <td>₦109,560.04</td>
                                    <td>
                                        <p class="canc-btn">Cancelled</p>
                                    </td>
                                    </tr>
                                    <tr class="green-tb">
                                    <td>#BCS101</td>
                                    <td>Mar 30, 2022</td>
                                    <td>Thomas White</td>
                                    <td>₦123,890.54</td>
                                    <td>
                                        <p class="paid-btn">Paid</p>
                                    </td>
                                    </tr>
                                    <tr>
                                    <td>#BCS101</td>
                                    <td>Mar 30, 2022</td>
                                    <td>Clinton Vincent</td>
                                    <td>₦89,560.04</td>
                                    <td>
                                        <p class="over-btn">Overdue</p>
                                    </td>
                                    </tr>
                                    <tr class="green-tb">
                                        <td>#BCS101</td>
                                        <td>Mar 30, 2022</td>
                                        <td>Grace James</td>
                                        <td>₦13,860.50</td>
                                        <td>
                                            <p class="unpaid-btn">Unpaid</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
               </div>
            </div>

                <!-- Logout Confirmation Modal -->
            <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            Are you sure you want to logout?
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
   <script>
        $(document).ready(function () {
            $('.show-icon').click(function (e) {
                e.preventDefault();

                $check = $(this).hasClass('fa-eye');

                if($check == true) {
                    $(this).removeClass('fa-eye');
                    $(this).addClass('fa-eye-slash');
                    $('.amt-text').hide();
                    $(this).before('<p class="fw-bold asterick">*******</p>');
                } else {
                    $(this).removeClass('fa-eye-slash');
                    $(this).addClass('fa-eye');
                    $('.amt-text').show();
                    $('.asterick').remove();
                }
            });

            $('.sec-show').click(function (e) {
                e.preventDefault();

                $check = $(this).hasClass('fa-eye');

                if($check == true) {
                    $(this).removeClass('fa-eye');
                    $(this).addClass('fa-eye-slash');
                    $('.t-baln').hide();
                    $(this).before('<p class="fw-bold asterick">*******</p>');
                } else {
                    $(this).removeClass('fa-eye-slash');
                    $(this).addClass('fa-eye');
                    $('.t-baln').show();
                    $('.asterick').remove();
                }
            });
        });
   </script>
</body>
</html>
