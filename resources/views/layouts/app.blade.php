<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Aplikasi Absensi')</title>

    <!-- Bootstrap 5 CSS (Opsional, bisa diganti Tailwind/CSS sendiri) -->
    <link href="https://jsdelivr.net" rel="stylesheet">
    
    <!-- Stack untuk CSS tambahan per halaman jika diperlukan -->
    @stack('styles')
</head>
<body class="bg-light">

    <!-- Include Navbar -->
    @include('layouts.navbar')

    <!-- Konten Utama -->
    <main class="container py-4">
        @yield('content')
    </main>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://jsdelivr.net"></script>

    <!-- Stack untuk Script JS tambahan per halaman -->
    @stack('scripts')

</body>
</html>
