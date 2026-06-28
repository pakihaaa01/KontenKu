<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('images/favicon.png') }}">
    <title>@yield('title')</title>

    <!-- Load jQuery dari local -->
    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Font Nunito Local -->
    <style>
        /* Nunito Font Face - WOFF2 Format */
        @font-face {
            font-family: 'Nunito';
            font-style: normal;
            font-weight: 300;
            src: url("{{ asset('fonts/nunito/Nunito-Light.woff2') }}") format('woff2');
            font-display: swap;
        }

        @font-face {
            font-family: 'Nunito';
            font-style: normal;
            font-weight: 400;
            src: url("{{ asset('fonts/nunito/Nunito-Regular.woff2') }}") format('woff2');
            font-display: swap;
        }

        @font-face {
            font-family: 'Nunito';
            font-style: normal;
            font-weight: 500;
            src: url("{{ asset('fonts/nunito/Nunito-Medium.woff2') }}") format('woff2');
            font-display: swap;
        }

        @font-face {
            font-family: 'Nunito';
            font-style: normal;
            font-weight: 600;
            src: url("{{ asset('fonts/nunito/Nunito-SemiBold.woff2') }}") format('woff2');
            font-display: swap;
        }

        @font-face {
            font-family: 'Nunito';
            font-style: normal;
            font-weight: 700;
            src: url("{{ asset('fonts/nunito/Nunito-Bold.woff2') }}") format('woff2');
            font-display: swap;
        }

        body {
            font-family: 'Nunito', sans-serif!important;
        }

        .glassmorphism {
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 
                0 4px 6px -1px rgba(0, 0, 0, 0.1),
                0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        @media (min-width: 1024px) {
            .glassmorphism {
                backdrop-filter: blur(4px); /* Kurangi blur radius */
                background: rgba(255, 255, 255, 0.9);
            }
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            min-height: 100vh;
        }
    </style>

    <script>
        tailwind.config = {
            theme: {
                fontFamily: {
                    'sans': ['Nunito', 'system-ui', 'sans-serif'],
                },
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>

    @stack('styles')
</head>

<body class="font-sans">
    <!-- Background Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-primary-200 rounded-full opacity-50 blur-xl"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-primary-300 rounded-full opacity-30 blur-xl"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-primary-100 rounded-full opacity-20 blur-xl"></div>
    </div>

    @yield('content')

    @stack('scripts')
</body>

</html>