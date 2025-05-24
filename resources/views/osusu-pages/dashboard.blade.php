@extends( 'layouts.index')

@section('title')
    Dashboard
@endsection

@section('content')
<div class="container cont-top mb-3">
    <!-- error messeage for group creation -->
    {{-- validation errors --}}
    @if ($errors->any() )
        <ul class="alert alert-danger p-3" id="AllMessage">
            @foreach ($errors->all() as $error )
                <p class="mb-0 text-danger">{{$error}}</p>
            @endforeach
        </ul>
    @endif

    <!-- success message for group request sent succesfully -->
    @if( session('status') )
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
            <!-- Invoice Table -->
            <div class="mt-3 mb-3 inv-card">
                <div class="px-1">
                    <div class="pt-3 inv-text d-flex justify-content-between">
                        <p>Transactions</p>
                        <a href="{{route('all.transactions')}}" class="text-primary" style="font-size: 14px">Show all Transactions</a>
                    </div>
                </div>

                <div class="row gy-3">
                    {{-- All transactions for dashboard --}}
                    <div class="col-12">

                        @if (count($transactions) === 0 && count($dashboardTransactions) === 0)
                            <div class="text-center"style="padding-bottom: 10rem; padding-top: 8rem;">
                                <p>No transactions made yet.</p>
                            </div>
                        @endif

                        {{-- Display the last 2 group contribution transactions --}}
                        @foreach ($transactions as $transaction)
                            <div class="bg-white border rounded p-3 shadow-sm hover-shadow transition-shadow mb-3">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start">
                                    <div class="d-flex align-items-center mb-3 mb-md-0">
                                        <div class="rounded-circle bg-success bg-opacity-10 d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7AC231" class="bi bi-arrow-up-right" viewBox="0 0 16 16">
                                                <path fill-rule="evenodd" d="M13.5 13.5a.5.5 0 0 1-.5.5H3a.5.5 0 0 1 0-1h9.293L3.146 3.854a.5.5 0 1 1 .708-.708L13 12.293V3a.5.5 0 0 1 1 0v10a.5.5 0 0 1-.5.5z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="fw-semibold mb-1">{{$transaction->description}}</p>
                                            <small class="text-muted">{{ $transaction->created_at->format('d M, Y H:i') }} - {{ $transaction->user->name }}</small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <p class="fw-bold mb-1 text-success">+ ₦{{ number_format($transaction->amount , 2) }}</p>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                                            <p class="mb-0">Success</p>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        {{-- Display the last 1 for dashboard wallet transactions --}}
                        @foreach ($dashboardTransactions as $dashboardTransaction)
                            <div class="bg-white border rounded p-3 shadow-sm hover-shadow transition-shadow mb-2">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start">
                                    <div class="d-flex align-items-center mb-3 mb-md-0">
                                        <div class="rounded-circle bg-success bg-opacity-10 d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7AC231" class="bi bi-arrow-up-right" viewBox="0 0 16 16">
                                                <path fill-rule="evenodd" d="M13.5 13.5a.5.5 0 0 1-.5.5H3a.5.5 0 0 1 0-1h9.293L3.146 3.854a.5.5 0 1 1 .708-.708L13 12.293V3a.5.5 0 0 1 1 0v10a.5.5 0 0 1-.5.5z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="fw-semibold mb-1">{{ $dashboardTransaction->description }}</p>
                                            <small class="text-muted">{{ $dashboardTransaction->created_at->format('d M, Y H:i') }}</small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <p class="fw-bold mb-1 text-success">+ ₦{{ number_format($dashboardTransaction->amount, 2) }}</p>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                                            {{ ucfirst($dashboardTransaction->status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach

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
                                {{-- <div class="modal fade " id="requestjoinModal-{{ $group->id }}" tabindex="-1" aria-labelledby="requestjoinModalLabel-{{ $group->id }}" aria-hidden="true" >
                                    <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <form action="{{ route('group.join.request')}}" method="POST">
                                            @csrf
                                            <div class="modal-header">
                                            <h5 class="modal-title">Terms and Conditions</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">

                                                <p class="fw-bold mb-0">Group Info: {{ $group->description }}</p>
                                                <p class="fw-bold  mb-0">Contribution amount: {{ $group->contribution_amount}}</p>
                                                <p class="fw-bold mb-0">Contribution frequency: {{ $group->contribution_frequency }}</p>
                                                <p class="fw-bold">Target Amount: {{ $group->total_amount }}</p>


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
                                </div> --}}
                                <div class="modal fade" id="requestjoinModal-{{ $group->id }}" tabindex="-1" aria-labelledby="requestjoinModalLabel-{{ $group->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content shadow border-0">
                                            <form action="{{ route('group.join.request') }}" method="POST">
                                                @csrf
                                                <div class="modal-header" style="background-color: #03D17A;">
                                                    <h5 class="modal-title text-white" id="requestjoinModalLabel-{{ $group->id }}">Join--{{ $group->group_name }}--Group</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>

                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <h6 class="fw-bold text-secondary">Group Information</h6>
                                                        <div class="mb-2"><strong>Description:</strong> {{ $group->description }}</div>
                                                        <div><strong>Contribution Amount:</strong> <span class="badge bg-light text-dark border" style="border-color: #7AC231;">₦{{ number_format($group->contribution_amount) }}</span></div>
                                                        <div><strong>Frequency:</strong> <span class="badge bg-light text-dark border" style="border-color: #7AC231;">{{ ucfirst($group->contribution_frequency) }}</span></div>
                                                        <div><strong>Target Amount:</strong> <span class="badge bg-light text-dark border" style="border-color: #7AC231;">₦{{ number_format($group->total_amount) }}</span></div>
                                                    </div>

                                                    <div class="border rounded p-3" style="border-left: 4px solid #03D17A;">
                                                        <p class="mb-1">By clicking <strong>"Join Group"</strong>, you agree to:</p>
                                                        <ul class="mb-0 ps-3">
                                                            <li>Terms and conditions</li>
                                                            <li>Contribution rules</li>
                                                            <li>Rotation order</li>
                                                            <li>Group duration set by admin</li>
                                                        </ul>
                                                    </div>

                                                    <div class="form-check mt-3">
                                                        <input class="form-check-input" type="checkbox" id="checkTerms-{{ $group->id }}" required>
                                                        <label class="form-check-label" for="checkTerms-{{ $group->id }}">
                                                            I accept the terms and conditions of this group.
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="modal-footer bg-light">
                                                    <input type="hidden" name="group_id" value="{{ $group->id }}">
                                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn text-white" style="background-color: #03D17A;">Join Group</button>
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


