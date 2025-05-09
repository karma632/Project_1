@extends('layouts.index')

@section('title')
    All groups
@endsection

@section('content')
<div class="container cont-top">
    <h3>All Groups</h3>
    <div class="row">
        @foreach($groups as $group)

            @php
                $hasPendingRequest = $pendingRequest->where('group_id', $group->id)->isNotEmpty();
            @endphp

            <div class="col-md-4">
                <div class="card mb-3 shadow-rounded-sm gc-cd">
                    <div class="card-body">
                        <h5 class="card-title">{{ $group->group_name }}</h5>
                        <p class="card-text">
                            Created By: {{ $group->admin->name ?? 'N/A' }} <br>
                            Members Joined: {{ $group->members->count() }} <br>
                            Duration: {{ $group->duration_days }} days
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

                            <p>Group: {{ $group->group_name }}</p>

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
    </div>
</div>

@endsection
