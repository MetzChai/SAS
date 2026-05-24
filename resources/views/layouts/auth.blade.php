<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — SAS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sas.css') }}">
</head>
<body class="auth-page">
    @if (session('success'))
        <div class="auth-toast alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="auth-toast alert alert-error">{{ session('error') }}</div>
    @endif

    @yield('content')

    <p class="auth-back">
        <a href="{{ route('home') }}">&larr; Back to public site</a>
    </p>
</body>
</html>
