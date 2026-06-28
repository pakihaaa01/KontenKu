<header class="glassmorphism rounded-2xl mx-6 mt-4 px-6 py-4">
    <div class="flex justify-between items-center">
        <div>
            <!-- Breadcrumb -->
            <nav class="flex mb-2" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('leader.dashboard') }}" class="inline-flex items-center text-primary-600 hover:text-primary-500">
                            <i class="fas fa-home mr-2"></i>
                            Dashboard
                        </a>
                    </li>
                    @if(isset($breadcrumbs))
                        @foreach($breadcrumbs as $breadcrumb)
                        <li>
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-primary-400 mx-2"></i>
                                <a href="{{ $breadcrumb['url'] }}" class="ml-1 text-primary-600 hover:text-primary-500 {{ $loop->last ? 'font-medium text-primary-900' : '' }}">
                                    {{ $breadcrumb['name'] }}
                                </a>
                            </div>
                        </li>
                        @endforeach
                    @endif
                </ol>
            </nav>
            
            <h1 class="text-2xl font-bold text-primary-900">@yield('page-title', 'Dashboard')</h1>
            <p class="text-primary-700">@yield('page-description', 'Selamat datang di SocialManager')</p>
        </div>
    </div>
</header>