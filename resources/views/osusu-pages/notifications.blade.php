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



    @if (count($invitations) === 0 && count($joinRequests) === 0)
        <div class="text-center"style="padding-bottom: 10rem; padding-top: 8rem;">
            <h5>No invitations or join requests.</h5>
        </div>
    @endif

    @foreach ($invitations as $invite)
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
    @endforeach
    @foreach ($joinRequests as $request)
        <div class="card p-3 mb-2">
            <p><strong>{{ $request->user->name }}</strong> wants to join your group <strong class="text-success">{{ $request->group->group_name }}</strong></p>
            <div class="d-flex gap-3">
                <form method="POST" action="{{ route('group.join.approve', $request->id) }}">
                    @csrf
                     <input type="hidden" name="request_id" value="{{ $request->id }}">
                    <button class="btn btn-success">Approve</button>
                </form>
                <form method="POST" action="{{ route('group.join.decline', $request->id) }}">
                    @csrf
                     <input type="hidden" name="request_id" value="{{ $request->id }}">
                    <button class="btn btn-danger">Decline</button>
                </form>
            </div>
        </div>
    @endforeach

</div>
@endsection
