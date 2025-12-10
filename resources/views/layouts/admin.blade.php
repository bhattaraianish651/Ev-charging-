
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; }
        .sidebar { 
            height: 100vh; 
            position: fixed; 
            left: 0; 
            top: 0; 
            width: 220px; 
            background-color: #343a40; 
            padding-top: 60px; 
        }
        .sidebar a, .sidebar .dropdown-btn { 
            display: block; 
            color: #fff; 
            padding: 15px; 
            text-decoration: none; 
            width: 100%;
            text-align: left;
            border: none;
            background: none;
            font-size: 16px;
        }
        .sidebar a:hover, .sidebar .dropdown-btn:hover { 
            background-color: #495057; 
        }
        .sidebar .dropdown-container {
            display: none;
            background-color: #495057;
        }
        .sidebar .dropdown-container a {
            padding-left: 30px;
        }
        .main-content { margin-left: 220px; padding: 20px; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Sidebar -->
<div class="sidebar">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>

    <!-- Charging Station Dropdown -->
    <button class="dropdown-btn">Charging Station <i class="bi bi-caret-down-fill float-end"></i></button>
    <div class="dropdown-container">
        <a href="{{ route('admin.stations.create') }}">Add Station</a>
        <a href="{{ route('admin.stations.index') }}">Show Stations</a>
        <a href="{{ route('admin.reservations.index') }}">Reservations</a>
    </div>

    <a href="{{ route('admin.users.index') }}">Users</a>
    <a href="{{ route('admin.sessions.index') }}">Sessions</a>
    <a href="{{ route('admin.payments.index') }}">Payments</a>
    <a href="{{ route('admin.reviews.index') }}">Reviews</a>
</div>

<!-- Main Content -->
<div class="main-content">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    var dropdown = document.getElementsByClassName("dropdown-btn");
    for (var i = 0; i < dropdown.length; i++) {
        dropdown[i].addEventListener("click", function() {
            this.classList.toggle("active");
            var dropdownContent = this.nextElementSibling;
            dropdownContent.style.display = dropdownContent.style.display === "block" ? "none" : "block";
        });
    }
</script>
@yield('scripts')
</body>
</html>
