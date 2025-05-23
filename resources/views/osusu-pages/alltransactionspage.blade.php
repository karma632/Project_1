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
            <div class="bg-white border rounded p-3 shadow-sm hover-shadow transition-shadow mb-2">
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
