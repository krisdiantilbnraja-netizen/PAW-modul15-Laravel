@extends('layouts.app')

@section('content')
    @include('default')

    <div class="container mt-4">
        <div class="card">
            <div class="card-header">
                My Profile
            </div>
            <div class="card-body">
                <p><strong>Nama:</strong> {{ $user->name }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
            </div>
        </div>
    </div>
@endsectionc