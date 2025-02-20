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
        
        <!-- checks if there is any group in the database -->
        @if ($groups->isEmpty())
        <div class="alert alert-warning p-3">
            <p>No groups yet. Create or be added to a group to get started!</p>
        </div>
        @else
        <ul class="ps-0">
            <!-- if there is any group it displays them -->
            @foreach ($groups as $group)
                <div class="row">
                    <!-- group wallet -->
                    <div class="col-lg-6">
                        <div class="mt-3 pb-3 shadow round-sid text-center">
                            <div class="p-3">
                                <p>{{ $group->group_name }}</p>
                                <div class="d-flex justify-content-center gap-3 align-items-center">
                                    <h1 class="t-baln">₦0.00</h1>
                                </div>
                            </div>
                        </div>

                        <div class="pt-5 d-flex justify-content-evenly">
                            <button class="d-flex gap-2 group-btn">
                                <i class="fas fa-arrow-up pt-1"></i>
                                <p class="mb-0">Pay in</p>
                            </button>

                            <button class="d-flex gap-2 group-btn" data-bs-toggle="modal" data-bs-target="#addMembersModal">
                                <i class="fas fa-plus pt-1"></i>
                                <p class="mb-0">Add members</p>
                            </button>

                            <button class="d-flex gap-2 group-btn3">
                                <i class="fas fa-arrow-down pt-1"></i>
                                <p class="mb-0">Pay in</p>
                            </button>
                        </div>
                    </div>

                    <!-- members card -->
                    <div class="col-lg-6 pt-4 ">
                        <div class="members-card d-flex justify-content-between">
                           <div>
                             <h2 class="pt-1">Danny</h2>
                           </div>

                           <div class="d-flex gap-4">
                             <p class="mb-0 pt-2" style="color: greenyellow;">+ ₦20,000.00</p>

                             <button class="d-flex gap-2 group-btn0">
                                <i class="fas fa-minus pt-1"></i>
                            </button>
                           </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </ul>
        @endif

        <!-- modal to create group -->
        <div class="modal fade " id="addMembersModal" tabindex="-1" aria-labelledby="addMembersModalLabel" aria-hidden="true" >
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
            
                <form action=""   method="" id="addMembers">
                    @csrf
                    <!-- automatically gets the group id -->
                    <input type="hidden" name="group_id" value="">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addMembersModalLabel">Add Members</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="group-name" class="form-label">Members email</label>
                            <input type="email" name="user_email" id="user_email" placeholder="Enter new member's email" required class="form-control">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Add Members</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection