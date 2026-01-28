<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Library Management System')</title>
    @if(isset($csrf_token) && $csrf_token)
    <meta name="csrf-token" content="{{ $csrf_token }}">
    @endif
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="https://res.cloudinary.com/ddgxpsauv/image/upload/v1769612328/Yellow_Blue_Simple_Cute_Book_Store_Logo_kipwss.png">
    <link rel="shortcut icon" type="image/png" href="https://res.cloudinary.com/ddgxpsauv/image/upload/v1769612328/Yellow_Blue_Simple_Cute_Book_Store_Logo_kipwss.png">
    <link rel="apple-touch-icon" href="https://res.cloudinary.com/ddgxpsauv/image/upload/v1769612328/Yellow_Blue_Simple_Cute_Book_Store_Logo_kipwss.png">
    <link rel="stylesheet" href="/library_management_system/assets/css/style.css">
    @stack('styles')
</head>
<body class="theme-light" data-theme="light">
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="/library_management_system/public/index.php" class="brand-link">
                    <img 
                        src="https://res.cloudinary.com/ddgxpsauv/image/upload/v1769612328/Yellow_Blue_Simple_Cute_Book_Store_Logo_kipwss.png" 
                        alt="Library Management System Logo" 
                        class="brand-logo"
                    >
                    <h1>Library Management System</h1>
                </a>
            </div>
            <div class="nav-menu">
                @if(isset($user) && $user)
                    <a href="/library_management_system/public/index.php" class="nav-link">Home</a>
                    <a href="/library_management_system/public/add-book.php" class="nav-link">Add Book</a>
                    <div class="nav-user">
                        <span class="user-email">{{ htmlspecialchars($user['email']) }}</span>
                        <a href="/library_management_system/public/logout.php" class="btn btn-secondary">Logout</a>
                    </div>
                @endif
                <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
                    <img src="https://res.cloudinary.com/ddgxpsauv/image/upload/v1769613066/light-bulb_c4bhh7.png" alt="Toggle theme" class="theme-icon">
                </button>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; {{ date('Y') }} Library Management System. All rights reserved.</p>
        </div>
    </footer>

    <script src="/library_management_system/assets/js/theme.js"></script>
    @stack('scripts')
</body>
</html>
