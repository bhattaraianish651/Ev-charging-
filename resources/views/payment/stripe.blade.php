
@extends('layouts.app')

@section('title', 'Pay with Stripe')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            {{-- Success / Error Messages --}}
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="card shadow">
                <div class="card-header text-center bg-dark text-white">
                    <h4>Pay with Stripe</h4>
                </div>
                <div class="card-body">
                    <p><strong>User:</strong> {{ $session->user->name }}</p>
                    <p><strong>Station:</strong> {{ $session->reservation->station->name }}</p>
                    <p><strong>Amount to Pay:</strong> Rs {{ $session->cost }}</p>

                    <form id="payment-form" action="{{ route('stripe.post', $session->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label>Card Number</label>
                            <input type="text" size="20" class="form-control card-number" placeholder="4242 4242 4242 4242" required>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label>CVC</label>
                                <input type="text" size="4" class="form-control card-cvc" placeholder="123" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Expiry Month</label>
                                <input type="text" size="2" class="form-control card-expiry-month" placeholder="MM" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Expiry Year</label>
                                <input type="text" size="4" class="form-control card-expiry-year" placeholder="YYYY" required>
                            </div>
                        </div>

                        <button class="btn btn-primary w-100 mt-3" type="submit">
                            Pay Rs {{ $session->cost }}
                        </button>
                    </form>
                </div>
            </div>

            <a href="{{ route('charging.show', $session->id) }}" class="btn btn-secondary w-100 mt-3">← Back</a>
        </div>
    </div>
</div>

{{-- Stripe JS --}}
<script src="https://js.stripe.com/v2/"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function() {
    var $form = $("#payment-form");

    $form.on('submit', function(e) {
        e.preventDefault();

        Stripe.setPublishableKey("{{ env('STRIPE_KEY') }}");

        Stripe.createToken({
            number: $('.card-number').val(),
            cvc: $('.card-cvc').val(),
            exp_month: $('.card-expiry-month').val(),
            exp_year: $('.card-expiry-year').val()
        }, stripeResponseHandler);

        return false;
    });

    function stripeResponseHandler(status, response) {
        if (response.error) {
            alert(response.error.message);
        } else {
            var token = response.id;
            $form.append("<input type='hidden' name='stripeToken' value='" + token + "'/>");
            $form.get(0).submit();
        }
    }
});
</script>
@endsection
