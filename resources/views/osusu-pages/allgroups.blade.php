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
    </div>
</div>

@endsection
