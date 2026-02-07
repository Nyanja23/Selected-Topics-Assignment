{{--
    LAYOUT TEMPLATE (layout.blade.php)
    
    BLADE TEMPLATES:
    Blade is Laravel's templating engine. It provides convenient shortcuts
    for common PHP functionality like loops, conditionals, and template inheritance.
    
    TEMPLATE INHERITANCE:
    This is the master layout that other views extend.
    - @yield('title') - Placeholder for page title
    - @yield('content') - Placeholder for page content
    
    Child views use @extends and @section to fill these placeholders.
    
    BOOTSTRAP CDN:
    We use Bootstrap 5 via CDN for styling without installing packages.
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    {{-- Page Title - Uses @yield to get title from child views --}}
    <title>@yield('title', 'Task Manager') - Task Management System</title>
    
    {{-- Bootstrap 5 CSS - CDN link for styling --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- Bootstrap Icons - For icons throughout the application --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    {{-- Custom Styles --}}
    <style>
        /* Main body styling */
        body {
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        
        /* Card hover effect for task cards */
        .task-card {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .task-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        /* Completed task styling */
        .task-completed {
            opacity: 0.7;
        }
        .task-completed .card-title {
            text-decoration: line-through;
        }
        
        /* Overdue task styling */
        .task-overdue {
            border-left: 4px solid #dc3545;
        }
        
        /* Navbar styling */
        .navbar-brand {
            font-weight: bold;
        }
        
        /* Footer styling */
        footer {
            margin-top: auto;
        }
    </style>
</head>
<body class="d-flex flex-column">
    {{-- 
        NAVIGATION BAR
        Bootstrap 5 responsive navbar component
    --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            {{-- Brand/Logo - Links to homepage --}}
            <a class="navbar-brand" href="{{ route('tasks.index') }}">
                <i class="bi bi-check2-square me-2"></i>
                Task Manager
            </a>
            
            {{-- Mobile toggle button --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            {{-- Navigation links --}}
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        {{-- 
                            route() helper generates URL from route name
                            request()->routeIs() checks if current route matches
                        --}}
                        <a class="nav-link {{ request()->routeIs('tasks.index') ? 'active' : '' }}" 
                           href="{{ route('tasks.index') }}">
                            <i class="bi bi-list-task me-1"></i> All Tasks
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tasks.create') ? 'active' : '' }}" 
                           href="{{ route('tasks.create') }}">
                            <i class="bi bi-plus-circle me-1"></i> New Task
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- MAIN CONTENT AREA --}}
    <main class="container my-4 flex-grow-1">
        {{--
            FLASH MESSAGES
            Display success/error messages stored in session.
            These are set using ->with() in controller redirects.
        --}}
        
        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        {{-- Error Message --}}
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{--
            @yield('content')
            This is where child view content will be inserted.
            Child views use @section('content') to define their content.
        --}}
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-light py-3 mt-auto">
        <div class="container text-center text-muted">
            <small>
                Task Management System &copy; {{ date('Y') }} | 
                Built with Laravel &amp; Bootstrap |
                Selected Topics in Software Engineering
            </small>
        </div>
    </footer>

    {{-- Bootstrap 5 JavaScript Bundle (includes Popper) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    {{-- Additional scripts section for child views --}}
    @yield('scripts')
</body>
</html>
