
@extends('layouts.admin')

@section('content')
<div class="row g-4 mt-5"> <!-- Top margin -->
    <!-- Total Users -->
    <div class="col-md-3">
        <div class="card text-center text-white" style="background-color: #000; padding: 20px;">
            <h6>Total Users</h6>
            <h3>{{ $totalUsers }}</h3>
        </div>
    </div>

    <!-- Total Stations -->
    <div class="col-md-3">
        <div class="card text-center text-white" style="background-color: #000; padding: 20px;">
            <h6>Total Stations</h6>
            <h3>{{ $totalStations }}</h3>
        </div>
    </div>

    <!-- Total Reservations -->
    <div class="col-md-3">
        <div class="card text-center text-white" style="background-color: #000; padding: 20px;">
            <h6>Total Reservations</h6>
            <h3>{{ $totalReservations }}</h3>
        </div>
    </div>

    <!-- Approved Reservations -->
    <div class="col-md-3">
        <div class="card text-center text-white" style="background-color: #000; padding: 20px;">
            <h6>Approved Reservations</h6>
            <h3>{{ $approvedReservations }}</h3>
        </div>
    </div>

    <!-- Rejected Reservations -->
    <div class="col-md-3 mt-3">
        <div class="card text-center text-white" style="background-color: #000; padding: 20px;">
            <h6>Rejected Reservations</h6>
            <h3>{{ $rejectedReservations }}</h3>
        </div>
    </div>

    <!-- Completed Sessions -->
    <div class="col-md-3 mt-3">
        <div class="card text-center text-white" style="background-color: #000; padding: 20px;">
            <h6>Completed Sessions</h6>
            <h3>{{ $completedSessions }}</h3>
        </div>
    </div>

    <!-- Running Sessions -->
    <div class="col-md-3 mt-3">
        <div class="card text-center text-white" style="background-color: #000; padding: 20px;">
            <h6>Running Sessions</h6>
            <h3>{{ $runningSessions }}</h3>
        </div>
    </div>

    <!-- Total Revenue -->
    <div class="col-md-3 mt-3">
        <div class="card text-center text-white" style="background-color: #000; padding: 20px;">
            <h6>Total Revenue</h6>
            <h3>Rs. {{ number_format($totalRevenue, 2) }}</h3>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mt-5">
    <!-- Pie Chart -->
    <div class="col-md-6">
        <div class="card text-white" style="background-color: #000; padding: 20px;">
            <h6 class="text-center mb-3">Reservations Status (Pie Chart)</h6>
            <canvas id="reservationsPieChart"></canvas>
        </div>
    </div>

    <!-- Bar Chart -->
    <div class="col-md-6">
        <div class="card text-white" style="background-color: #000; padding: 20px;">
            <h6 class="text-center mb-3">Sessions & Users (Bar Chart)</h6>
            <canvas id="statsBarChart"></canvas>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Pie Chart
    const pieCtx = document.getElementById('reservationsPieChart').getContext('2d');
    const reservationsPieChart = new Chart(pieCtx, {
        type: 'pie',
        data: {
            labels: ['Approved','Rejected','Pending'],
            datasets: [{
                data: [
                    {{ $approvedReservations }},
                    {{ $rejectedReservations }},
                    {{ $totalReservations - ($approvedReservations + $rejectedReservations) }}
                ],
                backgroundColor: ['#28a745','#dc3545','#ffc107'],
                borderColor: '#000',
                borderWidth: 1
            }]
        },
        options: {
            plugins: {
                legend: { labels: { color: '#fff' } }
            }
        }
    });

    // Bar Chart
    const barCtx = document.getElementById('statsBarChart').getContext('2d');
    const statsBarChart = new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: ['Users','Stations','Completed Sessions','Running Sessions','Revenue'],
            datasets: [{
                label: 'EV Stats',
                data: [
                    {{ $totalUsers }},
                    {{ $totalStations }},
                    {{ $completedSessions }},
                    {{ $runningSessions }},
                    {{ $totalRevenue }}
                ],
                backgroundColor: ['#007bff','#28a745','#17a2b8','#ffc107','#6f42c1']
            }]
        },
        options: {
            responsive:true,
            scales: {
                x: { ticks: { color: '#fff' }, grid: { color: '#444' } },
                y: { ticks: { color: '#fff' }, grid: { color: '#444' }, beginAtZero: true }
            },
            plugins: { legend: { labels: { color: '#fff' } } },
            layout: { padding: 20 }
        }
    });
</script>
@endsection
