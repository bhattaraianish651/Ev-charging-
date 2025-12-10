
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','EVCharge')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        body { 
            background: #f4f6f9; 
            font-family: Arial, sans-serif; 
        }

        /* Navbar styling */
        .navbar { background-color: #0d6efd; }
        .navbar .nav-link, .navbar .navbar-brand { 
            color: #fff !important; 
            font-weight: 500; 
        }
        .navbar .nav-link:hover { color: #e0e0e0 !important; }

        /* Card image */
        .card img { 
            height: 200px; 
            object-fit: cover; 
        }

        /* Card footer buttons */
        .card-footer a, .card-footer button { 
            min-width: 100px; 
        }

        /* Footer styling */
        footer { background-color: #0d1f33; color: #fff; padding: 40px 0; }
        footer a { color: #fff; text-decoration: none; }
        footer a:hover { text-decoration: underline; }
        .social-icons a { font-size: 1.5rem; margin-right: 10px; }

        /* Responsive adjustments */
        @media (max-width: 576px) {
            .navbar .navbar-nav { text-align: center; }
            .navbar .nav-item { margin-bottom: 0.5rem; }
            .card img { height: 150px; }
        }
        @media (min-width: 577px) and (max-width: 768px) {
            .card img { height: 180px; }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
      <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('home') }}">⚡ EVCharge</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('stations.index') }}">Stations</a></li>
            
            @guest
              <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
              <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
            @else
              <li class="nav-item"><a class="nav-link" href="{{ route('reservations.index') }}">My Reservations</a></li>
              <li class="nav-item">
    <a class="nav-link" href="{{ route('reviews.my') }}">My Reviews</a>
  </li>
  
  <li class="nav-item">
    <a class="nav-link" href="">History</a>
  </li>
              <li class="nav-item">
                <span class="nav-link">Welcome, {{ Auth::user()->name }}</span>
              </li>
              <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                </form>
              </li>
            @endguest
          </ul>
        </div>
      </div>
    </nav>

    <main class="container mt-4">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <!-- About -->
                <div class="col-md-4 mb-3">
                    <h5 class="fw-bold">EVCharge</h5>
                    <p>⚡ Empowering electric vehicle users with smart charging solutions. Find, charge, and go!</p>
                </div>

                <!-- Quick Links -->
                <div class="col-md-4 mb-3">
                    <h5 class="fw-bold">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('stations.index') }}">Stations</a></li>
                        @auth
                        <li><a href="{{ route('reservations.index') }}">My Reservations</a></li>
                        @endauth
                        <li><a href="#featured-stations">Featured Stations</a></li>
                    </ul>
                </div>

                <!-- Social -->
                <div class="col-md-4 mb-3">
                    <h5 class="fw-bold">Follow Us</h5>
                    <div class="social-icons">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-twitter"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
            </div>

            <hr class="bg-light">

            <div class="text-center small">
                &copy; {{ date('Y') }} EVCharge. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
