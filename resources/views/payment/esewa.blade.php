
@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h1 class="text-center mb-4">Pay with eSewa</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4 shadow-sm">
                <h4 class="text-center mb-3">Payment Summary</h4>
                <table class="table">
                    <tr>
                        <th>Amount:</th>
                        <td>Rs. {{ $amount }}</td>
                    </tr>
                    <tr>
                        <th>Payment Method:</th>
                        <td>eSewa</td>
                    </tr>
                </table>

                <form action="{{ route('user.esewa.verify') }}" method="POST">
                    @csrf
                    <input type="hidden" name="amt" value="{{ $amount }}">
                    <input type="hidden" name="pid" value="{{ $transaction_id }}">
                    <input type="hidden" name="scd" value="{{ config('esewa.merchant_code') }}">
                    <input type="hidden" name="su" value="{{ route('user.esewa.success') }}">
                    <input type="hidden" name="fu" value="{{ route('user.esewa.failed') }}">

                    <button type="submit" class="btn btn-success btn-block mt-3">
                        Pay with eSewa
                    </button>
                </form>

                <div class="text-center mt-3">
                    <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
