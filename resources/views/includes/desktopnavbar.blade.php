<!-- big screen side nav -->
<div class="col-lg-3 green-border d-none d-lg-block d-md-none ">
    <div class="fix-nav">
        <div>
            <div class="payable-image">
                <img src="" alt="">
            </div>
        </div>
        <div class="dashboard-list d-none d-lg-block">
            <ul class="list-unstyled">
                <li class="py-3 icon-s">
                    <a href="{{route('show.dash')}}" class="icon-a d-flex justify-content-between">
                        <div class="icon-s1"><i class="fas fa-grip px-4"></i> Dashboard</div>
                    </a>
                </li>

                <li class="py-3 icon-s">
                    <a href="{{ route('show.group') }}" class="icon-a d-flex justify-content-between">
                        <div class="icon-s1"><i class="fas fa-wallet px-4"></i> Circle</div>
                    </a>
                </li>

                <li class="py-3 icon-s">
                    <a href="{{ route('all.transactions')}}" class="icon-a d-flex justify-content-between">
                        <div class="icon-s1"><i class="fas fa-arrow-right-arrow-left px-4"></i>Transactions</div>
                    </a>
                </li>

                <li class="py-3 icon-s">
                    <a href=" {{route ('show.deposit')}}" class="icon-a d-flex justify-content-between">
                        <div class="icon-s1"><i class="fas fa-piggy-bank px-4"></i>Deposit</div>
                    </a>
                </li>
                <li class="py-3 icon-s">
                    <a href="{{route('show.transfer')}}" class="icon-a d-flex justify-content-between">
                        <div><i class="fas fa-money-bill-transfer px-4"></i>Transfer</div>
                    </a>
                </li>
                <li class="py-3 icon-s">
                    <a href=" {{ route('show.profile') }}" class="icon-a d-flex justify-content-between">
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
