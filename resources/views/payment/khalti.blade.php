
@extends('layouts.app')

@section('content')
<div class="container my-5 text-center">
    <h2>Pay with Khalti</h2>

    {{-- Display Amount --}}
    <p>Amount: <strong>NPR {{ number_format($session->cost, 2) }}</strong></p>

    <button id="khalti-button" class="btn btn-primary">Pay Now</button>
</div>

<script src="https://khalti.com/static/khalti-checkout.js"></script>
<script>
var config = {
    "publicKey": "{{ env('KHALTI_PUBLIC_KEY') }}",
    "productIdentity": "{{ $session->id }}",
    "productName": "Charging Session",
    "productUrl": "{{ route('charging.show', $session->id) }}",
    "eventHandler": {
        onSuccess (payload) {
            fetch("{{ route('payment.khalti.verify') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    token: payload.token,
                    amount: payload.amount,
                    session_id: "{{ $session->id }}"
                })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success){
                    alert(data.message);
                    window.location.href = "{{ route('charging.show', $session->id) }}";
                } else {
                    alert(data.message);
                }
            });
        },
        onError (err) {
            console.log(err);
            alert('Payment failed');
        },
        onClose () {
            console.log('Widget closed');
        }
    }
};

var checkout = new KhaltiCheckout(config);
document.getElementById("khalti-button").onclick = function () {
    checkout.show({amount: {{ $session->cost * 100 }} }); // convert to paisa
}
</script>
@endsection
