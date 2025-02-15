@extends('layouts.index')

@section('title')
    Circle page
@endsection

@section('content')
    <div class="container cont-top">
        <div class="row">
           

            <div class="">
                @if ($groups->isEmpty())
                
                <div class="alert alert-warning p-3">
                    <p>No groups yet. Create or join a group to get started!</p>
                </div>
                @else
                <ul>
                    @foreach ($groups as $group)
                    <h1>Your Group {{ $group->group_name }}</h1>
                        <div class="shadow">
                            <div class="text-center">
                                <p>0.00</p>
                            </div>
                        </div>
                    @endforeach
                </ul>
                @endif
            </div>
        </div>
    </div>
@endsection