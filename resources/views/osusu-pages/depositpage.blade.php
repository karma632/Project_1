@extends('layouts.index')

@section('title')
   Deposit-page
@endsection

@section('content')



    <div class="container cont-top">

        @if (session ('danger'))
            <div class="alert alert-danger" id="AllMessage">
                {{ session('danger', ) }}
            </div>
        @endif
        <div class="card mx-auto" style="max-width: 600px; border: none;">
            <div class="card-body p-4">
                <h1 class="fw-bold fs-4 text-center pb-4 depo-th"> Deposit and start your Contribution journey</h1>
            <form action="{{route('deposit.initiate')}}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ auth()->user()->email }}"placeholder="Enter your email" required>
                </div>

                <div class="mb-3">
                    <label for="amount" class="form-label">Amount (NGN)</label>
                    <div class="input-group">
                        <span class="input-group-text">₦</span>
                        <input type="number" class="form-control" id="amount" name="amount" placeholder="Enter amount" required>
                    </div>
                </div>

                <div class="d-grid mt-4">
                <button type="submit" class="d-flex align-items-center justify-content-center depo-button">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-credit-card me-2" viewBox="0 0 16 16">
                    <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v1H0V4z"/>
                    <path d="M0 7h16v5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V7zm3 2a1 1 0 0 0 0 2h2a1 1 0 0 0 0-2H3z"/>
                    </svg>
                    Pay with Paystack
                </button>
                </div>

                <div class="text-center text-muted small mt-3 ">
                <p>By clicking Pay, you agree to our <a href="#" class=" text-decoration-none">Terms & Conditions</a></p>
                </div>
            </form>
            </div>
        </div>
    </div>
@endsection
