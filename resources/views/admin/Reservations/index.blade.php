
@extends('layouts.admin')

@section('title', 'Admin — Reservations')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">User Reservations</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>User ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Station</th>
                <th>Date</th>
                <th>Time Slot</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reservations as $res)
            <tr>
                <td>{{ $res->user->id }}</td>
                <td>{{ $res->user->name }}</td>
                <td>{{ $res->user->email }}</td>
                <td>{{ $res->station->name }}</td>
                <td>{{ $res->date }}</td>
                <td>{{ $res->time_slot }}</td>
                <td>{{ ucfirst($res->status) }}</td>
                <td>
                    @if($res->status == 'pending')
                    <form action="{{ route('admin.reservations.updateStatus', $res->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="approved">
                        <button type="submit" class="btn btn-success btn-sm">Approve</button>
                    </form>

                    <form action="{{ route('admin.reservations.updateStatus', $res->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="cancelled">
                        <button type="submit" class="btn btn-danger btn-sm">Cancel</button>
                    </form>
                    @else
                        <span class="text-muted">No actions</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
