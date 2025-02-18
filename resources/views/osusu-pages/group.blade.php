@extends('layouts.index')

@section('title')
    Circle page
@endsection

@section('content')
    <div class="container cont-top">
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

                            <button class="d-flex gap-2 group-btn">
                                <i class="fas fa-plus pt-1"></i>
                                <p class="mb-0">Add members</p>
                            </button>

                            <button class="d-flex gap-2 group-btn3">
                                <i class="fas fa-arrow-down pt-1"></i>
                                <p class="mb-0">Pay in</p>
                            </button>
                        </div>
                    </div>

                    <div class="col-lg-6 pt-4 ">
                        <div class="members-card d-flex justify-content-between">
                           <div>
                             <h2 class="pt-1">Aliyu Hasn</h2>
                           </div>

                           <div class="d-flex gap-4">
                             <p class="mb-0 pt-2">₦20,000.00</p>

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
    </div>
@endsection