@extends('layouts.dashboard')

@section('title', 'Tambah Team - SocialManager')
@section('page-title', 'Tambah Team Member')
@section('page-description', 'Undang anggota baru ke dalam tim Anda')

@section('content')
<div class="space-y-6">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('leader.teams') }}" class="inline-flex items-center text-primary-600 hover:text-primary-500 transition duration-300">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Team Management
        </a>
    </div>

    <!-- Add Team Form -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Section -->
        <div class="lg:col-span-2">
            <div class="glassmorphism rounded-2xl p-6">
                <h3 class="text-lg font-bold text-primary-900 mb-6">Form Tambah Team Member</h3>
                
                @if(session('error'))
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

                @if(session('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                <form id="invite-form" action="{{ route('leader.teams.invite') }}" method="POST">
                    @csrf
                    
                    <!-- Step 1: Informasi Team Member -->
                    <div class="mb-8">
                        <div class="flex items-center mb-4">
                            <div class="w-8 h-8 bg-primary-600 rounded-full flex items-center justify-center text-white font-bold mr-3">1</div>
                            <h4 class="text-md font-semibold text-primary-800">Informasi Team Member</h4>
                        </div>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-primary-700 text-sm font-medium mb-2">Email Address *</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-envelope text-primary-400"></i>
                                    </div>
                                    <input type="email" name="email" required 
                                           class="w-full pl-10 bg-white/70 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300"
                                           placeholder="Masukkan email valid (contoh: user@gmail.com)...">
                                </div>
                                <p class="text-xs text-primary-600 mt-1">Hanya menerima email yang valid dan belum terdaftar di sistem.</p>
                            </div>
                            
                            <div>
                                <label class="block text-primary-700 text-sm font-medium mb-2">Jobdesk *</label>
                                <textarea name="jobdesk" rows="3" required 
                                          class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300" 
                                          placeholder="Deskripsi jobdesk team member..."></textarea>
                            </div>
                            
                            <div>
                                <label class="block text-primary-700 text-sm font-medium mb-2">Password *</label>
                                <div class="relative">
                                    <input type="text" name="readable_password" required 
                                           class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300" 
                                           placeholder="Password untuk login team member">
                                    <button type="button" onclick="generatePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-primary-600 hover:text-primary-700">
                                        <i class="fas fa-key mr-1"></i>
                                        Generate
                                    </button>
                                </div>
                                <p class="text-primary-600 text-xs mt-1">Password ini akan ditampilkan di dashboard Leader</p>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Konfirmasi -->
                    <div class="mb-8">
                        <div class="flex items-center mb-4">
                            <div class="w-8 h-8 bg-primary-600 rounded-full flex items-center justify-center text-white font-bold mr-3">2</div>
                            <h4 class="text-md font-semibold text-primary-800">Konfirmasi</h4>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                <div class="flex items-start">
                                    <i class="fas fa-exclamation-triangle text-yellow-500 mt-1 mr-3"></i>
                                    <div>
                                        <h5 class="font-medium text-yellow-800 mb-1">Informasi Penting</h5>
                                        <ul class="text-yellow-700 text-sm space-y-1">
                                            <li>• Team member akan menerima email invitation</li>
                                            <li>• Maksimal 5 team member per Leader</li>
                                            <li>• Leader dapat melihat password team member</li>
                                            <li>• Team member dapat dihapus kapan saja</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 pt-6 border-t border-white/20">
                        <a href="{{ route('leader.teams') }}" class="glassmorphism-dark text-primary-700 px-6 py-3 rounded-lg transition duration-300">
                            Batal
                        </a>
                        <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg transition duration-300">
                            <i class="fas fa-envelope mr-2"></i>
                            Kirim Undangan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="space-y-6">
            <!-- Team Stats -->
            <div class="glassmorphism rounded-2xl p-6">
                <h4 class="font-semibold text-primary-900 mb-4">Status Team</h4>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-primary-700">Slot Team:</span>
                        <span class="font-medium text-primary-900">{{ $currentTeamCount }}/5</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-primary-700">Slot Tersedia:</span>
                        <span class="font-medium {{ (5 - $currentTeamCount) > 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ 5 - $currentTeamCount }}
                        </span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-primary-600 h-2 rounded-full" style="width: {{ ($currentTeamCount / 5) * 100 }}%"></div>
                    </div>
                </div>
            </div>

            <!-- Team Guidelines -->
            <div class="glassmorphism rounded-2xl p-6">
                <h4 class="font-semibold text-primary-900 mb-4">Panduan Team</h4>
                <div class="space-y-3 text-sm text-primary-700">
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-check-circle text-green-500 mt-1"></i>
                        <span>Gunakan email yang valid (misal: gmail)</span>
                    </div>
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-check-circle text-green-500 mt-1"></i>
                        <span>Pastikan user belum terdaftar di sistem</span>
                    </div>
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-check-circle text-green-500 mt-1"></i>
                        <span>Berikan jobdesk yang jelas</span>
                    </div>
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-check-circle text-green-500 mt-1"></i>
                        <span>Gunakan password yang mudah diingat</span>
                    </div>
                </div>
            </div>

            <!-- Widget Removed: Available Users Count -->
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('invite-form');

    if (!form) {
        console.error('Invite form not found');
        return;
    }

    console.log('Invite form handler attached');

    form.addEventListener('submit', function(e) {
        console.log('Invite form submit event fired');
        e.preventDefault();

        const formData = new FormData(this);
        const email = formData.get('email');

        if (!email) {
            showError('Silakan masukkan email user');
            return;
        }
        
        // Show loading
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mengirim...';
        submitBtn.disabled = true;
        
        // Send invitation via AJAX
        fetch("{{ route('leader.teams.invite') }}", {
            method: 'POST',
            credentials: 'same-origin', // include session cookie so Laravel auth and CSRF work
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                email: email,
                jobdesk: formData.get('jobdesk'),
                readable_password: formData.get('readable_password')
            })
        })
        .then(response => {
            // Handle non-JSON responses (e.g., redirect to login or 419 page)
            const contentType = response.headers.get('content-type') || '';
            if (!response.ok) {
                if (contentType.indexOf('application/json') === -1) {
                    return response.text().then(text => { throw new Error('Server returned an unexpected response. Mungkin Anda perlu login kembali.'); });
                }
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                showSuccess(data.message);
                setTimeout(() => {
                    window.location.href = "{{ route('leader.teams') }}";
                }, 2000);
            } else {
                showError(data.message);
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        })
        .catch(error => {
            showError(error.message || 'Terjadi kesalahan. Silakan coba lagi.');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    });
});

function generatePassword() {
    const chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*";
    const length = 12;
    let password = "";
    for (let i = 0; i < length; i++) {
        const randomIndex = Math.floor(Math.random() * chars.length);
        password += chars[randomIndex];
    }
    document.querySelector('input[name="readable_password"]').value = password;
}

function showSuccess(message) {
    // Show success message
    const alert = document.createElement('div');
    alert.className = 'fixed top-4 right-4 bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-lg shadow-lg z-50';
    alert.innerHTML = `
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-3"></i>
            <span>${message}</span>
        </div>
    `;
    document.body.appendChild(alert);
    
    setTimeout(() => {
        alert.remove();
    }, 5000);
}

function showError(message) {
    // Show error message
    const alert = document.createElement('div');
    alert.className = 'fixed top-4 right-4 bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-lg shadow-lg z-50';
    alert.innerHTML = `
        <div class="flex items-center">
            <i class="fas fa-exclamation-circle mr-3"></i>
            <span>${message}</span>
        </div>
    `;
    document.body.appendChild(alert);
    
    setTimeout(() => {
        alert.remove();
    }, 5000);
}
</script>

<style>
.user-item:last-child {
    border-bottom: none;
}

.user-item:hover {
    background-color: rgba(59, 130, 246, 0.05);
}
</style>
@endsection