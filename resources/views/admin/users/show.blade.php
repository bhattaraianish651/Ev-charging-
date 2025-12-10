
@extends('layouts.admin')

@section('title', 'User Details')

@section('content')
<div class="container my-5">
    <h2>User Details</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow mt-3 p-3">
        <h5 class="mb-3">Basic Info</h5>
        <p><strong>ID:</strong> {{ $user->id }}</p>
        <p><strong>Name:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>User Type:</strong> {{ ucfirst($user->usertype) }}</p>
        <p><strong>Status:</strong> 
            <span class="badge {{ $user->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                {{ ucfirst($user->status) }}
            </span>
        </p>

        <h5 class="mt-4 mb-3">Station Info</h5>
        @if($user->station)
            <p><strong>Station Name:</strong> {{ $user->station->name }}</p>
            <p><strong>Location:</strong> {{ $user->station->location }}</p>
            <p><strong>Charger Type:</strong> {{ $user->station->charger_type }}</p>
            <p><strong>Capacity:</strong> {{ $user->station->capacity }}</p>
        @else
            <p>This user is not assigned to any station.</p>
        @endif

        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary mt-3">← Back to Users</a>
    </div>
</div>
@endsection
