@extends( 'layouts.index')

@section('title')
    Dashboard
@endsection

@section('content')
<div class="container cont-top">
    <!-- error messeage for group creation -->
    {{-- validation errors --}}
    @if ($errors->any())
        <ul class="alert alert-danger p-3" id="AllMessage">
            @foreach ($errors->all() as $error )
                <p class="mb-0 text-danger">{{$error}}</p>
            @endforeach
        </ul>
    @endif

    <!-- success message for group request sent succesfully -->
    @if(session('status'))
        <div class="alert alert-success" id="AllMessage">
            {{ session('status') }}
        </div>
    @endif

    <!-- error message to show that the user can only create one group -->
    @if (session('danger'))
        <div class="alert alert-danger" id="AllMessage">
            {{ session('danger', ) }}
        </div>
    @endif

    <div class="row">
        <div class="col-lg-6">
            <!-- Account Card -->
            <div class="mt-3 pb-3 shadow round-sid text-center bal-main">
                <div class="p-3">
                    <p>Total Balance</p>
                    <div class="d-flex justify-content-center gap-3 align-items-center">
                        <h1 class="t-baln">₦{{ number_format($dashboardWallet->balance ?? 0,2) }}</h1>
                        <i class=" sec-show fas fa-eye"></i>
                    </div>
                </div>
            </div>

            <!-- Create Group Card -->
            <div>
                <div class="mt-4">
                    <div class="pt-2 ps-1">
                        <p class="ove-txt">Overview</p>
                    </div>
                    <div class="mt-2 shadow round-sid bal-card" >
                        <div class="d-flex justify-content-between align-items-center p-2 text-white px-3 pt-4  ms-2">
                            <p class="wal-text">Save smarter, grow together</p>
                            <div class="wal-i">
                                <i class="fas fa-wallet text-success"></i>
                            </div>
                        </div>

                        <div class="p-3 d-flex gap-4 pt-4 pb-4 ms-2">
                            <button type="button" class="mem-bn text-white" data-bs-toggle="modal" data-bs-target="#createGroupModal">
                                <i class="fas fa-plus"></i>
                                    Create group
                            </button>
                        </div>
                    </div>
                </div>
            </div>


        </div>

        <div class="col-lg-6">
        <!-- Quick action card -->
            {{-- <div class="mt-5 shadow round-sid mb-5 pb-3 fs-3 quik-box">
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
            </div> --}}
            <!--Refer Box-->
            {{-- <div class="mb-3 shadow round-sid d-flex align-items-center justify-content-around p-2 pt-3 ref-box text-white ">
                <div>
                    <i class="fas fa-people-group ref-icon"></i>
                </div>
                <div>
                    <p class="re-text">Refer a friend and earn up to <br>
                        ₦1,000 airtime!</p>
                </div>
            </div> --}}

            <!-- Invoice Table -->
            <div class="mt-3 mb-3 inv-card">
                <div class="px-1">
                    <div class="pt-3 inv-text">
                    <p>Transactions</p>
                    </div>
                </div>

                {{-- <div class="table-responsive px-2">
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
                </div> --}}

                 <div class="row gy-3">
                    <!-- Transaction Item 1 - Failed -->
                    <div class="col-12">
                    <div class="bg-white border rounded p-3 shadow-sm hover-shadow transition-shadow">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start">
                        <div class="d-flex align-items-center mb-3 mb-md-0">
                            <div class="rounded-circle bg-success bg-opacity-10 d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7AC231" class="bi bi-arrow-down-right" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M2.5 2.5a.5.5 0 0 1 .5-.5H13a.5.5 0 0 1 0 1H3.707l9.147 9.146a.5.5 0 0 1-.708.708L3 3.707V13a.5.5 0 0 1-1 0V3a.5.5 0 0 1 .5-.5z"/>
                            </svg>
                            </div>
                            <div>
                                <p class="fw-semibold mb-1">Deposit</p>
                                <small class="text-muted">1st Jan, 08:32 - YAKUBU PRECIOUS ADURA</small>
                            </div>
                        </div>
                        <div class="text-end">
                            <p class="fw-bold mb-1">₦58,250.00</p>
                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">Failed</span>
                        </div>
                        </div>
                    </div>
                    </div>

                    <!-- Transaction Item 2 - Success -->
                    <div class="col-12">
                    <div class="bg-white border rounded p-3 shadow-sm hover-shadow transition-shadow">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start">
                        <div class="d-flex align-items-center mb-3 mb-md-0">
                            <div class="rounded-circle bg-success bg-opacity-10 d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7AC231" class="bi bi-arrow-up-right" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M13.5 13.5a.5.5 0 0 1-.5.5H3a.5.5 0 0 1 0-1h9.293L3.146 3.854a.5.5 0 1 1 .708-.708L13 12.293V3a.5.5 0 0 1 1 0v10a.5.5 0 0 1-.5.5z"/>
                            </svg>
                            </div>
                            <div>
                            <p class="fw-semibold mb-1">Money Sent</p>
                            <small class="text-muted">1st Jan, 08:32 - YAKUBU PRECIOUS ADURA</small>
                            </div>
                        </div>
                        <div class="text-end">
                            <p class="fw-bold mb-1">₦58,250.00</p>
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">Success</span>
                        </div>
                        </div>
                    </div>
                    </div>

                    <div class="col-12">
                    <div class="bg-white border rounded p-3 shadow-sm hover-shadow transition-shadow">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start">
                        <div class="d-flex align-items-center mb-3 mb-md-0">
                            <div class="rounded-circle bg-success bg-opacity-10 d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7AC231" class="bi bi-arrow-up-right" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M13.5 13.5a.5.5 0 0 1-.5.5H3a.5.5 0 0 1 0-1h9.293L3.146 3.854a.5.5 0 1 1 .708-.708L13 12.293V3a.5.5 0 0 1 1 0v10a.5.5 0 0 1-.5.5z"/>
                            </svg>
                            </div>
                            <div>
                            <p class="fw-semibold mb-1">Money Sent</p>
                            <small class="text-muted">1st Jan, 08:32 - YAKUBU PRECIOUS ADURA</small>
                            </div>
                        </div>
                        <div class="text-end">
                            <p class="fw-bold mb-1">₦58,250.00</p>
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">Success</span>
                        </div>
                        </div>
                    </div>
                    </div>
                </div>
            </div>

            <div class="container mt-4">
            </div>
        </div>

        {{-- all group cards --}}
        <div class="pb-3">
            <div class="d-flex justify-content-between pt-3">
                <div>
                    <p class="">Recent groups</p>
                </div>
                <div>
                    <a href="{{ route('all.groups') }}" class="text-primary">View all groups</a>
                </div>
            </div>

            <div class="position-relative">
                <div id="groupScroll" class="d-flex overflow-auto" style="gap: 1rem;">
                    <!-- Check if groups collection is empty -->
                    @if($groups->isEmpty())
                        <div class="text-center w-100 pt-5">
                            <p>No groups available yet</p>
                        </div>
                    @else

                        @foreach($groups as $group)

                            {{-- // Check if the user has a pending request for this group --}}
                            @php
                                $hasPendingRequest = $pendingRequest->where('group_id', $group->id)->isNotEmpty();
                            @endphp

                                <div class="card gc-cd" style="min-width: 250px; flex-shrink: 0;">
                                    <div class="card-body ">
                                        <h5 class="card-title">{{ $group->group_name }}</h5>
                                        <p class="card-text" style="font-size: 14px;">
                                            Created by: {{ $group->admin->name ?? 'Unknown' }}<br>
                                            Members: {{ $group->members_count }}<br>
                                            Contribution Cycle: {{ $group->duration_days }} days
                                        </p>
                                        <!-- Request Join Button -->
                                        @if($hasPendingRequest)
                                            <button class="btn btn-secondary btn-sm p-2" disabled>Pending</button>
                                        @elseif($group->members->contains('user_id', auth()->id()))
                                            <span class="badge bg-success p-3">You're a member</span>
                                        @else
                                            <button class="btn btn-primary btn-sm p-2" data-bs-toggle="modal" data-bs-target="#requestjoinModal-{{ $group->id }}" type="submit">View Group Info</button>
                                        @endif
                                    </div>
                                </div>


                                {{-- join group request modal --}}
                                <div class="modal fade " id="requestjoinModal-{{ $group->id }}" tabindex="-1" aria-labelledby="requestjoinModalLabel-{{ $group->id }}" aria-hidden="true" >
                                    <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <form action="{{ route('group.join.request')}}" method="POST">
                                            @csrf
                                            <div class="modal-header">
                                            <h5 class="modal-title">Terms and Conditions</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">

                                                <p>Group ID: {{ $group->id }}</p>

                                                <p>By clicking "Join Group",
                                                    you agree to the terms and conditions of this group,
                                                    including contribution rules, rotation order,
                                                    and group duration as set by the group admin.
                                                </p>

                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="" id="checkDefault" required>
                                                    <label class="form-check-label" for="checkDefault">
                                                    Do you accept the terms and conditions?
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <input type="hidden" name="group_id" value="{{ $group->id }}">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-success">Join group</button>
                                            </div>
                                        </form>
                                    </div>
                                    </div>
                                </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>


    <!-- modal to create group -->
    <div class="modal fade" id="createGroupModal" tabindex="-1" aria-labelledby="createGroupModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <form action="{{ route('createGroup') }}" method="POST" id="group-create">
                    @csrf

                    @if (session('error'))
                        <div class="alert alert-danger" id="AllMessage">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="modal-header">
                        <h5 class="modal-title" id="createGroupModalLabel">Create Group</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">

                        {{-- Group Name --}}
                        <div class="mb-3">
                            <label for="group-name" class="form-label">Group Name</label>
                            <input type="text" name="group_name" class="form-control" required>
                        </div>

                        {{-- Group Description --}}
                        <div class="mb-3">
                            <label for="group_description" class="form-label">Group Description</label>
                            <textarea name="description" class="form-control" rows="3" required></textarea>
                        </div>

                        {{-- Target and Contribution Amount --}}
                        <div class="d-flex gap-3">
                            <div class="mb-3 w-50">
                                <label for="total_contribution_amount" class="form-label">Target Amount</label>
                                <input type="number" name="total_amount" id="amount" class="form-control" required>
                            </div>

                            <div class="mb-3 w-50">
                                <label for="contribution_amount" class="form-label">Contribution Amount</label>
                                <input type="number" name="contribution_amount" id="amount" class="form-control" required>
                            </div>
                        </div>

                        {{-- Duration and Frequency --}}
                        <div class="d-flex gap-3">
                            <div class="w-50">
                                <label for="duration" class="form-label">Contribution Duration</label>
                                <input type="number" name="duration" id="duration" class="form-control mb-2" placeholder="Enter duration" required>

                                <select class="form-select form-select-sm" name="duration_unit" id="duration_unit" required>
                                    <option value="days">Days</option>
                                    <option value="weeks">Weeks</option>
                                    <option value="months">Months</option>
                                </select>
                            </div>

                            <div class="w-50">
                                <label for="contribution_frequency" class="form-label">Contribution Frequency</label>
                                <select name="contribution_frequency" class="form-select form-select-sm" id="contribution_frequency" required>
                                    <option value="daily">Daily</option>
                                    <option value="weekly">Weekly</option>
                                    <option value="monthly">Monthly</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Create Group</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection


