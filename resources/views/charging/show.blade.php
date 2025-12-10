
@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h1 class="text-center mb-4">Charging Session</h1>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <ul class="list-group mb-4">
                <li class="list-group-item"><strong>Station:</strong> {{ $session->reservation->station->name }}</li>
                <li class="list-group-item"><strong>Start Time:</strong> {{ $session->start_time->format('d M Y, H:i') }}</li>
                <li class="list-group-item"><strong>End Time:</strong> 
                    {{ $session->end_time ? $session->end_time->format('d M Y, H:i') : 'Charging in progress...' }}
                </li>
                <li class="list-group-item"><strong>Status:</strong> 
                    <span class="badge {{ $session->status=='running' ? 'bg-success' : 'bg-secondary' }}">
                        {{ ucfirst($session->status) }}
                    </span>
                </li>
                @if($session->status=='completed')
                    <li class="list-group-item"><strong>Energy Used:</strong> {{ $session->energy_used }} kWh</li>
                    <li class="list-group-item"><strong>Total Cost:</strong> Rs {{ $session->cost }}</li>
                @endif
            </ul>

            {{-- Actions --}}
            @if($session->status=='running')
                <form method="POST" action="{{ route('charging.stop', $session->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100">Stop Charging</button>
                </form>

            @elseif($session->status=='completed' && $session->payment_status=='pending')
                <h4 class="mb-3 text-center">Choose Payment Method</h4>

                <div class="row text-center g-3">
                    {{-- eSewa --}}
                    <div class="col-12 col-md-3">
                        <a href="{{route('payment.esewa',$session->id)}}" class="card shadow-sm border-0 h-100 text-decoration-none">
                            <div class="card-body">
                                <img src="{{ asset('images/esewa.png') }}" alt="eSewa" class="img-fluid mb-2" style="max-height:60px;">
                                  <h6 class="text-dark">Pay with Esewa</h6>

                            </div>
                        </a>
                    </div>

                    {{-- Khalti --}}
                    <div class="col-12 col-md-3">
                        <div id="khalti-card" class="card shadow-sm border-0 h-100 text-decoration-none" style="cursor:pointer;">
                            <div class="card-body">
                                <img src="{{ asset('images/khalti.png') }}" alt="Khalti" class="img-fluid mb-2" style="max-height:60px;">
                                <h6 class="text-primary">Pay with Khalti</h6>
                                
                            </div>
                        </div>
                    </div>

                    {{-- Stripe --}}
<div class="col-12 col-md-3">
    <a href="{{ route('stripe', $session->id) }}" class="card shadow-sm border-0 h-100 text-decoration-none">
        <div class="card-body">
            <img src="{{ asset('images/stripe.png') }}" alt="Stripe" class="img-fluid mb-2" style="max-height:60px;">
            <h6 class="text-dark">Pay with Stripe</h6>
            
        </div>
    </a>
</div>


                    
                    
                    {{-- Cash on Delivery --}}
<div class="col-12 col-md-3">
    <a href="{{ route('cod', $session->id) }}" class="card shadow-sm border-0 h-100 text-decoration-none">
        <div class="card-body text-center">
            <img src="{{ asset('images/cod.png') }}" alt="Cash on Delivery" class="img-fluid mb-2" style="max-height:60px;">
            <h6 class="text-dark">Cash on Delivery</h6>
        
        </div>
    </a>
</div>

                   
                    

            @else
                <a href="{{ route('reservations.index') }}" class="btn btn-secondary w-100">
                    Back to My Reservations
                </a>
            @endif
        </div>
    </div>
</div>
@endsection
