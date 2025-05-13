@extends('layouts.index')

@section('title')
    Circle page
@endsection

@section('content')

    <div class="container cont-top">

        <!-- success message for group created succesfully -->
        @if (session('status'))
            <div class="alert alert-success" id="AllMessage">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger" id="AllMessage">
                {{ session('error') }}
            </div>
        @endif


        {{-- to show if there is an existing group or not --}}
        @if ($groups->isEmpty())
            <div class="alert alert-warning p-3">
                <p>No groups yet. Create or be added to a group to get started!</p>
            </div>
        @else
            @foreach ($groups as $group)
                @if($group->members->contains('user_id', auth()->id()))
                    <div class="row mb-4">
                        <!-- Group Wallet -->
                        <div class="col-lg-6">
                            <div class="d-flex justify-content-between align-items-center ">
                                <p style="font-weight: 400">Group</p>

                                <p>Duration:
                                    @if ($group->duration_days % 30 == 0)
                                        {{ $group->duration_days / 30 }} months
                                    @elseif ($group->duration_days % 7 == 0)
                                        {{ $group->duration_days / 7 }} weeks
                                    @else
                                        {{ $group->duration_days }} days
                                    @endif
                                </p>
                            </div>

                            <div class="">
                                <!-- Main progress bar -->
                                <div>
                                    <div>
                                        <p style="font-size: 15px" class="fw-bold">Total Amount: {{ number_format($group->total_amount,2)}}</p>
                                    </div>
                                    <div class="progress" style="height: 30px;">
                                        <div class="progress-bar" role="progressbar" style="width: {{ $groupProgress }}%; background-color:#03D17A" aria-valuenow="{{ $groupProgress }}" aria-valuemin="0" aria-valuemax="100">
                                            {{ number_format($groupProgress, 2) }}%
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- wallet card --}}
                            <div class="mt-3 pb-3 shadow round-sid text-center bal-main">
                                <div class="p-3 position-relative">
                                    <p>{{ $group->group_name }}</p>

                                    @if(auth()->user() && auth()->user()->id === $group->admin_id)
                                        <div>
                                            <button class="closegroup fas fa-door-open" data-bs-toggle="modal" data-bs-target="#closegroupModal_{{ $group->id }}"></button>
                                        </div>
                                    @endif

                                    <div class="d-flex justify-content-center gap-3 align-items-center">
                                        <h1 class="t-baln">₦{{ number_format($group->wallet->balance, 2) }}</h1>
                                    </div>
                                </div>
                            </div>

                            {{-- the contribution buttons --}}
                            <div class="pt-5 d-flex justify-content-evenly">
                                <button class="d-flex gap-2 group-btn" data-bs-toggle="modal" data-bs-target="#payinModal_{{ $group->id }}">
                                    <i class="fas fa-arrow-up pt-1"></i>
                                    <p class="mb-0">Pay in</p>
                                </button>
                                {{-- if the logged in user is not an admin this button will not show --}}
                                @if(auth()->user() && auth()->user()->id === $group->admin_id)
                                    <button class="d-flex gap-2 group-btn" data-bs-toggle="modal" data-bs-target="#addMembersModal_{{ $group->id }}">
                                        <i class="fas fa-plus pt-1"></i>
                                        <p class="mb-0">Add members</p>
                                    </button>
                                @endif

                             @if ($positionsSet)
                                <!-- Positions are set: Show Pay Out for all -->
                                <button class="d-flex gap-2 group-btn3" data-bs-toggle="modal" data-bs-target="#payOutModal_{{ $group->id }}">
                                    <i class="fas fa-arrow-down pt-1"></i>
                                    <p class="mb-0">Pay out</p>
                                </button>
                            @elseif(auth()->check() && auth()->user()->id === $group->admin_id)
                                <!-- Positions are NOT set: Show 'Pay out Position' ONLY for Admin -->
                                <button class="d-flex gap-2 group-btn3" data-bs-toggle="modal" data-bs-target="#setWithdrawalModal_{{ $group->id }}">
                                    <i class="fas fa-plus pt-1"></i>
                                    <p class="mb-0">Pay out Position</p>
                                </button>
                            @endif


                            </div>

                        </div>
                        <!-- Members Card -->
                        <div class="col-lg-6 pt-4">
                            @if ($group->members->isEmpty())
                                <p>No members yet.</p>
                            @else

                                @foreach ($group->members as $member)
                                @if ($member->user_id == auth()->id())
                                    @if ($isMyTurn)
                                        <p class="text-success fw-bold mb-0">Your schedule withdraw date is: {{\Carbon\Carbon::parse($nextPayoutDate)->format('F jS \a\t h:i A')}}!</p>
                                    @endif
                                @endif   
                                

                                    <div class="members-card mb-2">
                                        <div class=" d-flex justify-content-between ">
                                            <div>
                                                <h2 class="pt-1 mb-0">{{ $member->user->name ?? 'Unknown' }}</h2>
                                            </div>
                                        
                                            <div class="d-flex gap-4">
                                                <p class="mb-0 pt-2" style="color: white;">{{ $member->role }} </p>
                                                {{-- if the logged in user is not an admin this button will not show --}}
                                                @if(auth()->check())
                                                    {{-- Case 1: User is the admin and this is not the admin's own card --}}
                                                    @if(auth()->user()->id === $group->admin_id && $member->user->id !== auth()->user()->id)
                                                        <button class="d-flex gap-2 group-btn0" data-bs-toggle="modal" data-bs-target="#RemovememberModal_{{ $member->id }}">
                                                            <i class="fas fa-minus pt-1"></i>
                                        
                                                        </button>
                                                    {{-- Case 2: User is not the admin and this is their own member card --}}
                                                    @elseif(auth()->user()->id !== $group->admin_id && $member->user->id === auth()->user()->id)
                                                        <button class="d-flex gap-2 group-btn0" data-bs-toggle="modal" data-bs-target="#RemovememberModal_{{ $member->id }}">
                                                            <i class="fas fa-minus pt-1"></i>
                                                        </button>
                                                    @endif
                                                @endif
                                        
                                            </div>
                                        
                                        </div>
                                         @if ($member->user_id == auth()->id())
                                            <div class="d-flex justify-content-between mb-0">
                                                <p class="mb-0 text-danger" style="font-size:15px ">{{ $group->contribution_frequency}}: {{number_format($group->contribution_amount, 2)}}</p>
                                                <p class="mb-0">Pay-out Position: {{ $member->withdrawal_position }}</p>   
                                            </div>
                                         @endif
                                    </div>

                                @endforeach
                                
                            @endif
                        </div>

                        <!-- Invoice Table -->
                        <div class="container down-main">
                            <div class="mt-4 inv-card shadow">
                                <div class="px-1 d-flex justify-content-between align-items-center">
                                    <div class="pt-3 inv-text">
                                        <p>Transactions</p>
                                    </div>
                                </div>

                                <!-- Table of transactions -->
                                <div class="px-2">
                                    @if ($transactions->isEmpty())
                                        <p class="text-center" style="padding: 4rem;">No transactions found.</p>
                                    @else
                                        {{-- <table class="table table-border t-main">
                                            <thead class="table-light">
                                                <tr>
                                                    <th scope="col">Type</th>
                                                    <th scope="col">Date</th>
                                                    <th scope="col">Recipient</th>
                                                    <th scope="col">Amount</th>
                                                    <th scope="col">Description</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($transactions as $transaction)
                                                    <tr class="green-tb">

                                                        @if ($transaction->type === 'pay_in')
                                                            <td class="text-success">{{ $transaction->type }}</td>
                                                        @else
                                                            <td class="text-danger">{{ $transaction->type }}</td>
                                                        @endif


                                                        <td>{{ \Carbon\Carbon::parse($transaction->created_at)->format('M d, Y') }}</td>
                                                        <td>{{ $transaction->user->name }}</td>

                                                        @if ($transaction->type === 'pay_in')
                                                            <td class="text-success">+ ₦{{ number_format($transaction->amount, 2) }}</td>
                                                        @else
                                                            <td class="text-danger  ">- ₦{{ number_format($transaction->amount, 2) }}</td>
                                                        @endif

                                                        <td>{{ $transaction->description }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table> --}}
                                        @foreach ($transactions as $transaction)
                                            <div class="row gy-3">
                                            <!-- Transaction Item 1 - -->
                                            <div class="col-12 mb-3">
                                                <div class="bg-white border rounded p-3 shadow-sm hover-shadow transition-shadow mt-1">
                                                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start">
                                                        <div class="d-flex align-items-center mb-3 mb-md-0">
                                                            <div class="rounded-circle bg-success bg-opacity-10 d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;">
                                                                @if ($transaction->type === 'pay_in')
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#7AC231" class="bi bi-arrow-up-right" viewBox="0 0 16 16">
                                                                        <path fill-rule="evenodd" d="M13.5 2.5a.5.5 0 0 1 .5.5V13a.5.5 0 0 1-1 0V3.707l-9.146 9.147a.5.5 0 0 1-.708-.708L12.293 3H2a.5.5 0 0 1 0-1h11z"/>
                                                                    </svg>
                                                                @else
                                                                    <div class="rounded-circle bg-danger bg-opacity-10 d-flex justify-content-center align-items-center" style="width: 40px; height: 40px;">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#DC3545" class="bi bi-arrow-down-right" viewBox="0 0 16 16">
                                                                            <path fill-rule="evenodd" d="M2.5 2.5a.5.5 0 0 1 .5-.5H13a.5.5 0 0 1 0 1H3.707l9.147 9.146a.5.5 0 0 1-.708.708L3 3.707V13a.5.5 0 0 1-1 0V3a.5.5 0 0 1 .5-.5z"/>
                                                                        </svg>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            <div>
                                                                @if ($transaction->type === 'pay_in')
                                                                    <p class="fw-semibold mb-1 text-success">{{ $transaction->description }}</p>
                                                                @else
                                                                    <p class="fw-semibold mb-1 text-danger">{{ $transaction->description }}</p>
                                                                @endif
                                                            <small class="text-muted">{{ \Carbon\Carbon::parse($transaction->created_at)->format('M d, Y') }}-{{ $transaction->user->name }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="text-end">
                                                            @if ($transaction->type === 'pay_in')
                                                                <p class="fw-bold mb-1 text-success"> + ₦{{ number_format($transaction->amount, 2) }}</p>
                                                            @else
                                                            <p class="fw-bold mb-1 text-danger"> + ₦{{ number_format($transaction->amount, 2) }}</p>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>

                                <!-- Pagination -->
                                @if($transactions->isNotEmpty())
                                <nav aria-label="Page navigation example">
                                    <ul class="pagination justify-content-end gap-2">
                                        <!-- Previous Page Link -->
                                        <li class="page-item {{ $transactions->onFirstPage() ? 'disabled' : '' }}">
                                            <a class="page-link" href="{{ $transactions->previousPageUrl() }}" aria-label="Previous">
                                                <span aria-hidden="true">&laquo;</span>
                                            </a>
                                        </li>

                                        <!-- Page Number Links -->
                                        @foreach ($transactions->getUrlRange(1, $transactions->lastPage()) as $page => $url)
                                            <li class="page-item {{ $transactions->currentPage() == $page ? 'active' : '' }}">
                                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                            </li>
                                        @endforeach

                                        <!-- Next Page Link -->
                                        <li class="page-item {{ $transactions->hasMorePages() ? '' : 'disabled' }}">
                                            <a class="page-link" href="{{ $transactions->nextPageUrl() }}" aria-label="Next">
                                                <span aria-hidden="true">&raquo;</span>
                                            </a>
                                        </li>
                                    </ul>
                                </nav>

                                @endif
                            </div>
                        </div>


                        <!-- Add Members Modal -->
                        <div class="modal fade" id="addMembersModal_{{ $group->id }}" tabindex="-1" aria-labelledby="addMembersModalLabel_{{ $group->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('addMember', $group->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="group_id" value="{{ $group->id }}">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="addMembersModalLabel_{{ $group->id }}">Add Members to {{ $group->group_name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="user_email" class="form-label">Member's Email</label>
                                                <input type="email" name="user_email" id="user_email" placeholder="Enter new member's email" required class="form-control">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-success">Send invitation</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Remove Member Confirmation Modal -->
                        @foreach ($group->members as $member)
                            <div class="modal fade" id="RemovememberModal_{{ $member->id }}" tabindex="-1" aria-labelledby="RemovememberModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">


                                        {{-- to Confirm if the logged in user wants to leave the group --}}
                                        @if(auth()->user()->id !== $group->admin_id && $member->user->id === auth()->user()->id)
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="RemovememberModalLabel">Confirm to leave group</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>

                                            <div class="modal-body">
                                                Are you sure you want to leave <span class="fw-bold text-danger">{{ $group->group_name }} ?</span>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <form action="{{route('leave.group')}}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="group_id" value="{{ $group->id }}">
                                                    <input type="hidden" name="user_id" value="{{ $member->user->id }}">
                                                    <button type="submit" class="btn btn-danger">Leave</button>
                                                </form>
                                            </div>

                                        @else

                                        {{-- to Confirm if the logged in user(the admin) wants to remove a member from the group --}}
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="RemovememberModalLabel">Confirm To Remove Member</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                Are you sure you want to remove <span class="fw-bold text-danger">{{ $member->user->name ?? 'Unknown' }} ?</span>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <form action="{{route('removeMember')}}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="group_id" value="{{ $group->id }}">
                                                    <input type="hidden" name="user_id" value="{{ $member->user->id }}">
                                                    <button type="submit" class="btn btn-danger">Remove</button>
                                                </form>
                                            </div>

                                        @endif

                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <!-- Pay In Modal -->
                        <div class="modal fade" id="payinModal_{{ $group->id }}" tabindex="-1" aria-labelledby="payinModalLabel_{{ $group->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('pay.in', $group->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="group_id" value="{{ $group->id }}">
                                        <input type="hidden" name="user_id" value="{{ auth()->id() }} ">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="payinModalLabel_{{ $group->id }}">Contribute to {{ $group->group_name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                             <div class="mb-3">
                                                <p>Pay in the Sum of {{ number_format($group->contribution_amount,2)}} To {{ $group->group_name }}</p>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-success">Pay in</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Pay Out Modal -->
                        <div class="modal fade" id="payOutModal_{{ $group->id }}" tabindex="-1" aria-labelledby="payOutModalLabel_{{ $group->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('pay.out', $group->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="group_id" value="{{ $group->id }}">
                                        <input type="hidden" name="user_id" value="{{ auth()->id() }} ">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="payOutModalLabel_{{ $group->id }}">Withdraw from {{ $group->group_name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <p>Withdraw the sum of {{ number_format($group->total_amount,2)}} from {{ $group->group_name }}</p>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-success">Pay out</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Modal for Setting Withdrawal Positions -->
                        <div class="modal fade" id="setWithdrawalModal_{{ $group->id }}" tabindex="-1" aria-labelledby="setWithdrawalModalLabel_{{ $group->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="setWithdrawalModalLabel_{{ $group->id }}">Set Withdrawal Positions for Group {{ $group->id }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form id="withdrawalPositionsForm_{{ $group->id }}" action="{{route('withdraw.position')}}" method="POST">
                                        @csrf
                                        <input type="hidden" name="group_id" id="group_id_{{ $group->id }}" value="{{ $group->id }}"> <!-- Hidden field for group_id -->
                                        <div class="modal-body">
                                            <h6>Select Withdrawal Position for Each Member</h6>

                                            <!-- Loop Through Group Members -->
                                            @foreach($group->members as $member)
                                                <div class="mb-1">
                                                    <label for="withdrawal_position_{{ $member->id }}" class="form-label">{{ $member->user->name }}</label>
                                                    <select id="withdrawal_position_{{ $member->id }}" name="withdrawal_position[{{ $member->id }}]" class="form-select withdrawal-select">
                                                        <option value="1" {{ $member->withdrawal_position == 1 ? 'selected' : '' }}>Position 1</option>
                                                        <option value="2" {{ $member->withdrawal_position == 2 ? 'selected' : '' }}>Position 2</option>
                                                        <option value="3" {{ $member->withdrawal_position == 3 ? 'selected' : '' }}>Position 3</option>
                                                        <option value="4" {{ $member->withdrawal_position == 4 ? 'selected' : '' }}>Position 4</option>
                                                        <!-- Add more positions as necessary -->
                                                    </select>
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Save Positions</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>



                        {{-- Modal to close group --}}
                        <div class="modal fade" id="closegroupModal_{{ $group->id }}" tabindex="-1" aria-labelledby="closegroupModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="closegroupModalLabel">Confirm To close group</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Are you sure you want to close <span class="fw-bold text-danger">{{ $group->group_name ?? 'Unknown' }} ?</span>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <form action="{{route('close.group')}}" method="POST">
                                            @csrf
                                            <input type="hidden" name="group_id" value="{{ $group->id }}">
                                            <button type="submit" class="btn btn-danger">Close</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        @endif
    </div>
@endsection
