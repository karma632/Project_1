@extends('layouts.index')

@section('title')
    All Transactions page
@endsection

@section('content')
    <div class="container col-12 cont-top">

        <div class="d-flex justify-content-between align-items-center ">
            <h5 class="">All Transactions</h5>
        </div>

        @if (count($transactions) === 0 && count($dashboardTransactions) === 0)
            <div class="text-center"style="padding-bottom: 10rem; padding-top: 8rem;">
                <p>No transactions made yet.</p>
            </div>
        @endif

        {{-- Display the last 2 group contribution transactions --}}
        @foreach ($transactions as $transaction)
            @if ($transaction->type === 'pay_in')
                <div class="bg-white border rounded p-3 shadow-sm hover-shadow transition-shadow mb-2">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start">
                        <div class="d-flex align-items-center mb-3 mb-md-0">
                            <div class="rounded-circle bg-success bg-opacity-10 d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;">
                                <i class="fas fa-up-long text-success"></i>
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
            @else
                <div class="bg-white border rounded p-3 shadow-sm hover-shadow transition-shadow mb-2">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start">
                        <div class="d-flex align-items-center mb-3 mb-md-0">
                            <div class="rounded-circle bg-success bg-opacity-10 d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;">
                                <i class="fas fa-down-long text-danger"></i>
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
            @endif
        @endforeach

        {{-- Display the last 1 for dashboard wallet transactions --}}
        @foreach ($dashboardTransactions as $dashboardTransaction)
            @if ($dashboardTransaction->description === 'Deposit with paystack')
                <div class="bg-white border rounded p-3 shadow-sm hover-shadow transition-shadow mb-2">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start">
                        <div class="d-flex align-items-center mb-3 mb-md-0">
                            <div class="rounded-circle bg-success bg-opacity-10 d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;">
                                <i class="fas fa-up-long text-success"></i>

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
            @else
                <div class="bg-white border rounded p-3 shadow-sm hover-shadow transition-shadow mb-2">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start">
                        <div class="d-flex align-items-center mb-3 mb-md-0">
                            <div class="rounded-circle bg-danger bg-opacity-10 d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;">
                                <i class="fas fa-down-long text-danger"></i>
                            </div>
                            <div>
                                <p class="fw-semibold mb-1">{{ $dashboardTransaction->description }}</p>
                                <small class="text-muted">{{ $dashboardTransaction->created_at->format('d M, Y H:i') }}</small>
                            </div>
                        </div>
                        <div class="text-end">
                            <p class="fw-bold mb-1 text-danger">+ ₦{{ number_format($dashboardTransaction->amount, 2) }}</p>
                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">
                                {{ ucfirst($dashboardTransaction->status) }}
                            </span>
                        </div>
                    </div>
                </div>
            @endif

        @endforeach

        <!-- Pagination -->
        @if($transactions && $dashboardTransactions -> isNotEmpty())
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
@endsection
