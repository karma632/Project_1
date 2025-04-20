@extends('layouts.index')

@section('title')
    Notifications page
@endsection

@section('content')
<div class="container cont-top">
    <!-- success message for group created succesfully -->
    @if(session('status'))
        <div class="alert alert-success" id="AllMessage">
            {{ session('status') }}
        </div>
    @endif

     @if (session('error'))
         <div class="alert alert-danger" id="AllMessage">
             {{ session('error') }}
         </div>
     @endif

    <h4>Pending Invitations</h4>
    @forelse ($invitations as $invite)
        <div class="card mb-2 p-3">
            <p>You’ve been invited to join <strong>{{ $invite->group->group_name }}</strong></p>
            <div class="d-flex gap-3">
                <form method="POST" action="{{ route('accept.invite', $invite->id) }}" class="d-inline">
                    @csrf
                    <input type="hidden" name="invitation_id" value="{{ $invite->id }}">
                    <button type="submit" class="btn btn-success">Accept</button>
                </form>

                <form method="POST" action="{{ route('decline.invite', $invite->id) }}" class="d-inline">
                    @csrf
                    <input type="hidden" name="invitation_id" value="{{ $invite->id }}">
                    <button type="submit" class="btn btn-danger">Decline</button>
                </form>
            </div>
        </div>
    @empty
        <p>No pending invitations.</p>
    @endforelse
</div>
@endsection
