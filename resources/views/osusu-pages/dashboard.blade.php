@extends('layouts.index')

@section('title')
    Dashboard
@endsection

@section('content')
<div class="container cont-top">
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
                                                <p class="wal-text">Save smarter, grow together</p>
                                                <div class="wal-i">
                                                    <i class="fas fa-wallet text-success"></i>
                                                </div>
                                            </div>

                                            <div class="d-flex align-items-center p-2 text-white px-3 pt-3 ms-2">
                                                <p class="amt-text">Start by creating a group</p>
                                            </div>

                                            <div class="p-3 d-flex gap-4 pt-4 pb-4 ms-2">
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
@endsection

