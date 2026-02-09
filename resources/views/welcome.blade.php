<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'CodePulse Africa') }} | Tech Heartbeat of Africa</title>
    <meta name="description" content="CodePulse Africa - The ultimate tech heartbeat, providing advanced insights and digital solutions across the continent.">
    <meta name="keywords" content="Tech, Africa, Software Development, CodePulse, Digital Innovation">
    <link rel="canonical" href="{{ url()->current() }}" />

    <meta property="og:type" content="website">
    <meta property="og:title" content="CodePulse Africa | Tech Heartbeat of Africa">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset('images/logo.png') }}">

    <meta name="theme-color" content="#f3f4f6">
    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    </head>
<body class="bg-[#06162d] font-sans antialiased overflow-x-hidden">

    <div id="app"></div>

    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

    <script>
        window.toast = (message, type = 'success') => {
            Toastify({
                text: message,
                duration: 3500,
                close: true,
                gravity: "top",
                position: "right",
                stopOnFocus: true,
                style: {
                    background: type === 'success' ? "#10b981" : "#ef4444",
                    borderRadius: "8px",
                    boxShadow: "0 10px 15px -3px rgba(0, 0, 0, 0.1)"
                },
            }).showToast();
        };

        // Register Service Worker for PWA
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js');
            });
        }
    </script>
</body>
</html>
