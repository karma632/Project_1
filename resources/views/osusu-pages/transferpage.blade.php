@extends('layouts.index')

@section('title')
    Transfer page
@endsection

@section('content' )

    <div class="container cont-top">

        @if(session('error'))
            <div class="alert alert-danger" id="AllMessage">
                {{ session('error') }}
            </div>
        @endif

        @if(session('status'))
            <div class="alert alert-success" id="AllMessage">
                {{ session('status') }}
            </div>
        @endif

        <h5>Transfer Page</h5>
        <hr>

        <div class="card mx-auto" style="max-width: 600px; width: 100%; border: none;">
            <div class="card-body p-4">
                <form action="{{route('transfer')}}" method="POST">
                    @csrf
                    <!-- Amount input -->
                    <div class="mb-3">
                        <label for="amount">Amount</label>
                        <input type="number"step="0.01" min="0" name="amount" class="form-control" required>
                    </div>

                     <div class="mb-3">
                        <label for="amount">Account number</label>
                        <input type="text" maxlength="12" pattern="\d*" name="account_number" class="form-control" required>
                    </div>

                    <!-- Bank name selection -->
                    <label for="bank_name">Recipent Bank</label>
                    <select class="form-select form-select-sm pb-2 pt-2" name="bank_name" id="bank_name" required>
                        <option value="" disabled selected>Select Bank</option>
                        <option value="Kuda">Kuda Bank</option>
                        <option value="Zenith-Bank">Zenith Bank</option>
                        <option value="Access-Bank">Access Bank</option>
                        <option value="Opay">Opay</option>
                    </select>

                    <!-- Centered button -->
                    <div class="text-center mt-3">
                        <button class="btn btn-success" type="submit">Transfer Funds</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
