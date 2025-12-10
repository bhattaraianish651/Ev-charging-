@extends('layouts.app')

@section('title', 'Cash on Delivery Payment')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="card shadow">
                <div class="card-header text-center bg-dark text-white">
                    <h4>Cash on Delivery</h4>
                </div>
                <div class="card-body">
                    <p><strong>User:</strong> {{ $session->user->name }}</p>
                    <p><strong>Station:</strong> {{ $session->reservation->station->name }}</p>
                    <p><strong>Amount to Pay:</strong> Rs {{ $session->cost }}</p>

                    <form action="{{ route('cod.post', $session->id) }}" method="POST">
                        @csrf
                        <p>Please pay the amount in cash when you reach the charging station.</p>
                        <button class="btn btn-primary w-100 mt-3" type="submit">
                            Confirm Cash on Delivery
                        </button>
                    </form>
                </div>
            </div>

            <a href="{{ route('charging.show', $session->id) }}" class="btn btn-secondary w-100 mt-3">← Back</a>
        </div>
    </div>
</div>
@endsection
