
@extends('layouts.admin') {{-- Your admin layout --}}

@section('title', 'Payments')

@section('content')
<div class="container-fluid mt-5"> <!-- Top margin -->

    <h2 class="mb-4 text-center text-black">Payments</h2> <!-- Centered heading -->

    <div class="card bg-dark text-white shadow-lg border-0">
        <div class="card-body table-responsive">

            <table class="table table-hover table-bordered table-dark align-middle" id="paymentsTable">
                <thead class="table-secondary text-dark">
                    <tr>
                        <th>ID</th>
                        <th>User Name</th>
                        <th>User Email</th>
                        <th>Method</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Transaction ID</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td>{{ $payment->id }}</td>
                            <td>{{ $payment->user->name ?? 'N/A' }}</td>
                            <td>{{ $payment->user->email ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-info text-dark">{{ ucfirst($payment->method) }}</span>
                            </td>
                            <td>${{ number_format($payment->amount, 2) }}</td>
                            <td>
                                <span class="badge bg-{{ $payment->status === 'completed' ? 'success' : 'warning' }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                            <td>{{ $payment->transaction_id }}</td>
                            <td>{{ $payment->created_at->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">No payments found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $payments->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>
</div>
@endsection
