
@extends('layouts.admin')

@section('content')
<div class="container mt-5"> <!-- Added top margin -->
    <h2 class="mb-4 text-center">Charging Sessions</h2> <!-- Centered heading -->

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>User Name</th>
                <th>User Email</th>
                <th>Station Name</th>
                <th>Station Location</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Energy Used (kWh)</th>
                <th>Cost ($)</th>
                <th>Status</th>
                <th>Payment Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sessions as $session)
                <tr>
                    <td>{{ $session->id }}</td>
                    <td>{{ $session->user->name ?? 'N/A' }}</td>
                    <td>{{ $session->user->email ?? 'N/A' }}</td>
                    <td>{{ $session->station->name ?? 'N/A' }}</td>
                    <td>{{ $session->station->location ?? 'N/A' }}</td>
                    <td>{{ $session->start_time }}</td>
                    <td>{{ $session->end_time }}</td>
                    <td>{{ $session->energy_used ?? '0' }}</td>
                    <td>{{ $session->cost ?? '0.00' }}</td>
                    <td>{{ ucfirst($session->status) }}</td>
                    <td>{{ ucfirst($session->payment_status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="text-center">No charging sessions found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
