<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Dinonaktifkan - KontenKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="/images/favicon.png">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full bg-white rounded-lg shadow-lg p-8 text-center">
        <div class="mb-6">
            <div class="mx-auto w-16 h-16 bg-red-100 rounded-full flex items-center justify-center">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 15.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
        </div>
        
        <h1 class="text-2xl font-bold text-gray-900 mb-4">
            Akun Dinonaktifkan
        </h1>
        
        <div class="mb-6">
            <p class="text-gray-600 mb-4">
                @if(isset($message) && strpos($message, 'Leader') !== false)
                    <strong>Leader Anda telah dinonaktifkan.</strong><br>
                @else
                    <strong>Akun Anda telah dinonaktifkan.</strong><br>
                @endif
                
                @if(isset($message) && strpos($message, 'Leader') !== false)
                    Team dashboard tidak dapat diakses saat ini.
                @else
                    Anda tidak dapat mengakses dashboard saat ini.
                @endif
            </p>
            
            <p class="text-sm text-gray-500">
                @if(isset($message) && strpos($message, 'Leader') !== false)
                    Hubungi administrator untuk informasi lebih lanjut.
                @else
                    Hubungi administrator untuk aktivasi kembali.
                @endif
            </p>
        </div>
        
        <div class="space-y-3">
            <div class="bg-blue-50 border border-blue-200 rounded-md p-3">
                <p class="text-sm text-blue-800">
                    <strong>Langkah Selanjutnya:</strong><br>
                    • Hubungi administrator sistem<br>
                    • Jelaskan alasan kebutuhan akses<br>
                    • Tunggu konfirmasi aktivasi
                </p>
            </div>
            
            <div class="text-xs text-gray-400 border-t pt-3">
                <p>Email: admin@kontenku.com</p>
                <p>ID: {{ Auth::id() ?? 'N/A' }}</p>
                <p>Waktu: {{ now()->format('d/m/Y H:i:s') }}</p>
            </div>
        </div>
        
        <div class="mt-6">
            <a href="{{ route('login') }}" 
               class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                </svg>
                Kembali ke Login
            </a>
        </div>
    </div>
</body>
</html>
