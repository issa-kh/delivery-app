<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" 
      type="image/png" 
      href="{{asset($logo)}}">
    <title> @yield('title')</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{asset("assets/css/style.css")}}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome لأيقونات الشريط الجانبي -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        .navbar-custom {
            background-color: #343a40; /* لون داكن */
            color: white;
        }
        .navbar-custom .navbar-brand, .navbar-custom .nav-link {
            color: white;
        }
        .navbar-custom .nav-link {
            font-size: 18px;
        }
        .navbar-custom .notification-icon {
            font-size: 24px; /* تكبير أيقونة الإشعارات */
            color: white;
        }
        .sidebar {
            background-color: #222; /* لون داكن للشريط الجانبي */
            min-height: 100vh;
        }
        .sidebar a {
            color: white;
        }
        .sidebar a.active {
            background-color: #0d6efd; /* لون مختلف للعنصر النشط */
            color: white;
        }
        .sidebar i {
            margin-right: 10px;
        }
        .logo-img {
            width: 50px;
            height: 50px;
            object-fit: cover; /* لجعل الصورة تتناسب داخل الحاوية */
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <!-- شعار المطعم -->
            <a class="navbar-brand" href="{{route('admin.dashboard')}}">
                <img src="{{ asset($logo) }}" alt="Restaurant Logo" class="rounded-circle logo-img me-2"> {{ $restaurantName }}
            </a>

            

            <!-- أيقونة الإشعارات وزر الخروج -->
            <ul class="navbar-nav ms-auto">
                
                <li class="nav-item">
                    <!-- زر الخروج -->
                    <a class="nav-link" href="{{Route('admin.logout')}}">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky">
                    <ul class="nav flex-column">
                        
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('admin.orders.index')}}">
                                <i class="fas fa-history"></i> Order History
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('admin.users.index')}}">
                                <i class="fas fa-users"></i> User Management
                            </a>
                        </li>
                       

                        <!-- إضافة Categories -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('admin.categories.index')}}">
                                <i class="fas fa-tags"></i> Categories
                            </a>
                        </li>

                        <!-- إضافة Products -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('admin.products.index')}}">
                                <i class="fas fa-box"></i> Products
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('admin.advertisements.index')}}">
                                <i class="fas fa-bullhorn"></i> Advertisments
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('admin.restaurants.edit')}}">
                                <i class="fas fa-utensils"></i> Restaurant Details
                            </a>
                        </li>

                        
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('assets/script.js')}}"></script>
</body>
</html>