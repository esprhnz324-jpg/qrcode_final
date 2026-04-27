<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">

    @yield('styles')
</head>
<body>

<header>
    <div class="header-inner">
        <a href="{{ route('students.index') }}" class="brand">
            <div>
                <div class="brand-name">StudentQRCode</div>
                <div class="brand-sub">Management System</div>
            </div>
        </a>
    </div>
</header>

<div class="wrap content">
    @if(session('success'))
        <div class="alert alert-success">
            <div class="alert-icon">✓</div>
            {{ session('success') }}
        </div>
    @endif

    @yield('content')
</div>

</body>
</html>