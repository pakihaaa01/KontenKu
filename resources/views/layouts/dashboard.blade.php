<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SocialManager</title>

    <link rel="icon" href="{{ asset('images/favicon.png') }}">
    <title>@yield('title')</title>


    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <!-- Load jQuery dari local -->
    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>

    <!-- Tailwind CSS -->
    <script src="{{ asset('js/tailwind.js') }}"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Quill.js Rich Text Editor -->
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>

    <style>
        /* Nunito Font Face */
        @font-face {
            font-family: 'Nunito';
            font-style: normal;
            font-weight: 300;
            src: url("{{ asset('fonts/nunito/Nunito-Light.ttf') }}") format('truetype');
            font-display: swap;
        }

        @font-face {
            font-family: 'Nunito';
            font-style: normal;
            font-weight: 400;
            src: url("{{ asset('fonts/nunito/Nunito-Regular.ttf') }}") format('truetype');
            font-display: swap;
        }

        @font-face {
            font-family: 'Nunito';
            font-style: normal;
            font-weight: 500;
            src: url("{{ asset('fonts/nunito/Nunito-Medium.ttf') }}") format('truetype');
            font-display: swap;
        }

        @font-face {
            font-family: 'Nunito';
            font-style: normal;
            font-weight: 600;
            src: url("{{ asset('fonts/nunito/Nunito-SemiBold.ttf') }}") format('truetype');
            font-display: swap;
        }

        @font-face {
            font-family: 'Nunito';
            font-style: normal;
            font-weight: 700;
            src: url("{{ asset('fonts/nunito/Nunito-Bold.ttf') }}") format('truetype');
            font-display: swap;
        }

        /* Apply Nunito to all elements */
        body {
            font-family: 'Nunito', sans-serif;
        }

        .glassmorphism {
            background: rgba(255, 255, 255, 0.5);
            /* backdrop-filter: blur(10px); */
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
        }

        .glassmorphism-dark {
            background: rgba(255, 255, 255, 0.1);
            /* backdrop-filter: blur(10px); */
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-glass {
            background: rgba(255, 255, 255, 0.5);
            /* backdrop-filter: blur(20px); */
            border-right: 1px solid rgba(255, 255, 255, 0.2);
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
<body class="font-sans bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <!-- Background Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-primary-200 rounded-full opacity-30 blur-xl"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-primary-300 rounded-full opacity-20 blur-xl"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-primary-100 rounded-full opacity-10 blur-xl"></div>
    </div>

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        @include('partials.sidebar')
        
        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            @include('partials.header')
            
            <!-- Page Content -->
            <main class="flex-1 p-6 overflow-auto">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')

    @if (isset($charts) && $charts)
    <script src="{{ asset('js/chart.js') }}"></script>
    @endif

    <script>
        jQuery(document).ready(function($) {
            // User dropdown toggle
            $('#user-menu').on('click', function(e) {
                e.stopPropagation();
                $('#user-dropdown').toggleClass('hidden');
            });

            // Close dropdown when clicking outside
            $(document).on('click', function() {
                $('#user-dropdown').addClass('hidden');
            });

            // Active sidebar item
            $('.sidebar-item').on('click', function() {
                $('.sidebar-item').removeClass('active');
                $(this).addClass('active');
            });

            // Initialize active item based on current page
            const currentPath = window.location.pathname;
            $('.sidebar-item a').each(function() {
                if ($(this).attr('href') === currentPath) {
                    $(this).parent().addClass('active');
                }
            });
        });
    </script>
</body>

</html>