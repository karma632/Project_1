@extends('layouts.index')

@section('title')
    Profile page
@endsection

@section('content')
    <div class="container cont-top">
        @if(session('status'))
            <div class="alert alert-success" id="AllMessage">
                {{ session('status') }}
            </div>
        @endif
        <h5>My Profile Page</h5>
        <hr>

       <div class="container my-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form action="{{route('update.profile')}}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ Auth::user()->name }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ Auth::user()->email }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="text" class="form-control" id="phone" name="phone" value="{{ Auth::user()->phone }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="state" class="form-label">State of Origin</label>
                                <input type="text" class="form-control" id="state" name="state" value="{{ Auth::user()->state }}" required>
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn text-white" style="background-color: #7AC231;">Update Profile</button>
                        </div>
                    </form>
                </div>
            </div>
       </div>


    </div>



@endsection
