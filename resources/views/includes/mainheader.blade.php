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
                                <img src="" alt="" width="50px" class="px-1">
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