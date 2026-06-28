<!-- Sidebar -->
<aside class="sidebar-glass w-64 min-h-screen py-6 px-4 flex flex-col">
    <!-- Logo -->
    <div class="flex items-center space-x-2 mb-8 px-4">
        <img src="{{ asset('images/favicon.png') }}" alt="Logo KontenKu">
    </div>

    <!-- Navigation -->
    <nav class="flex-1">
        <ul class="space-y-2">
            @if(Auth::user()->isAdmin())
                <!-- Admin Menu -->
                <li>
                    <a href="{{ route('admin.index') }}" class="flex items-center space-x-3 px-4 py-3 text-primary-700 rounded-lg hover:bg-white/30 transition duration-300 {{ request()->routeIs('admin.dashboard') ? 'bg-white/40 text-primary-800' : '' }}">
                        <i class="fas fa-chart-bar w-5"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.users') }}" class="flex items-center space-x-3 px-4 py-3 text-primary-700 rounded-lg hover:bg-white/30 transition duration-300 {{ request()->routeIs('admin.users') ? 'bg-white/40 text-primary-800' : '' }}">
                        <i class="fas fa-users w-5"></i>
                        <span>Manajemen User</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.categories') }}" class="flex items-center space-x-3 px-4 py-3 text-primary-700 rounded-lg hover:bg-white/30 transition duration-300 {{ request()->routeIs('admin.categories') ? 'bg-white/40 text-primary-800' : '' }}">
                        <i class="fas fa-tags w-5"></i>
                        <span>Kategori Konten</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.niches') }}" class="flex items-center space-x-3 px-4 py-3 text-primary-700 rounded-lg hover:bg-white/30 transition duration-300 {{ request()->routeIs('admin.niches') ? 'bg-white/40 text-primary-800' : '' }}">
                        <i class="fas fa-layer-group w-5"></i>
                        <span>Niche Akun</span>
                    </a>
                </li>

            @elseif(Auth::user()->isLeader())
                <!-- Leader Menu -->
                <li>
                    <a href="{{ route('leader.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 text-primary-700 rounded-lg hover:bg-white/30 transition duration-300 {{ request()->routeIs('leader.dashboard') ? 'bg-white/40 text-primary-800' : '' }}">
                        <i class="fas fa-chart-bar w-5"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('leader.scheduler') }}" class="flex items-center space-x-3 px-4 py-3 text-primary-700 rounded-lg hover:bg-white/30 transition duration-300 {{ request()->routeIs('leader.scheduler') ? 'bg-white/40 text-primary-800' : '' }}">
                        <i class="fas fa-calendar-alt w-5"></i>
                        <span>Scheduler</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('leader.teams') }}" class="flex items-center space-x-3 px-4 py-3 text-primary-700 rounded-lg hover:bg-white/30 transition duration-300 {{ request()->routeIs('leader.teams') ? 'bg-white/40 text-primary-800' : '' }}">
                        <i class="fas fa-users w-5"></i>
                        <span>Team & Task</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('leader.profile') }}" class="flex items-center space-x-3 px-4 py-3 text-primary-700 rounded-lg hover:bg-white/30 transition duration-300 {{ request()->routeIs('leader.profile') ? 'bg-white/40 text-primary-800' : '' }}">
                        <i class="fas fa-user w-5"></i>
                        <span>Profile</span>
                    </a>
                </li>

            @elseif(Auth::user()->isTeam())
                <!-- Team Menu -->
                <li>
                    <a href="{{ route('team.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 text-primary-700 rounded-lg hover:bg-white/30 transition duration-300 {{ request()->routeIs('team.dashboard') ? 'bg-white/40 text-primary-800' : '' }}">
                        <i class="fas fa-chart-bar w-5"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('team.tasks') }}" class="flex items-center space-x-3 px-4 py-3 text-primary-700 rounded-lg hover:bg-white/30 transition duration-300 {{ request()->routeIs('team.tasks') ? 'bg-white/40 text-primary-800' : '' }}">
                        <i class="fas fa-tasks w-5"></i>
                        <span>Task</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('team.scheduler') }}" class="flex items-center space-x-3 px-4 py-3 text-primary-700 rounded-lg hover:bg-white/30 transition duration-300 {{ request()->routeIs('team.scheduler') ? 'bg-white/40 text-primary-800' : '' }}">
                        <i class="fas fa-calendar-alt w-5"></i>
                        <span>Scheduler</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('team.generator') }}" class="flex items-center space-x-3 px-4 py-3 text-primary-700 rounded-lg hover:bg-white/30 transition duration-300 {{ request()->routeIs('team.generator') ? 'bg-white/40 text-primary-800' : '' }}">
                        <i class="fas fa-robot w-5"></i>
                        <span>Generator</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('team.profile') }}" class="flex items-center space-x-3 px-4 py-3 text-primary-700 rounded-lg hover:bg-white/30 transition duration-300 {{ request()->routeIs('team.profile') ? 'bg-white/40 text-primary-800' : '' }}">
                        <i class="fas fa-user w-5"></i>
                        <span>Profile</span>
                    </a>
                </li>
            @endif
        </ul>
    </nav>

    <!-- Logout -->
    <div class="pt-6 border-t border-white/20">
        <button onclick="showLogoutConfirmation()" class="w-full flex items-center space-x-3 px-4 py-3 text-red-600 rounded-lg hover:bg-red-50 transition duration-300">
            <i class="fas fa-sign-out-alt w-5"></i>
            <span>Logout</span>
        </button>
    </div>
</aside>

<!-- Logout Confirmation Modal -->
<div id="logoutModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="glassmorphism rounded-2xl p-6 max-w-sm w-full mx-4">
        <div class="text-center">
            <i class="fas fa-exclamation-triangle text-yellow-500 text-4xl mb-4"></i>
            <h3 class="text-lg font-bold text-primary-900 mb-2">Konfirmasi Logout</h3>
            <p class="text-primary-700 mb-6">Apakah Anda yakin ingin logout?</p>
            <div class="flex space-x-3">
                <button onclick="hideLogoutConfirmation()" class="flex-1 glassmorphism-dark text-primary-700 py-2 px-4 rounded-lg transition duration-300">
                    Batal
                </button>
                <form method="POST" action="{{ route('logout') }}" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-lg transition duration-300">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function showLogoutConfirmation() {
        document.getElementById('logoutModal').classList.remove('hidden');
    }

    function hideLogoutConfirmation() {
        document.getElementById('logoutModal').classList.add('hidden');
    }

    // Close modal when clicking outside
    document.getElementById('logoutModal').addEventListener('click', function(e) {
        if (e.target === this) {
            hideLogoutConfirmation();
        }
    });
</script>