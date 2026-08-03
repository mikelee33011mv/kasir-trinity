<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"crossorigin="anonymous"referrerpolicy="no-referrer" />
    @vite('resources/css/app.css')
    <title>Document</title>
</head>
<body>
    <div class="min-h-screen flex items-center justify-center bg-gray-50 px-4">
        <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-sm border border-gray-100">
            <!-- Judul & Deskripsi -->
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Reset OTP</h2>
                <p class="text-sm text-gray-500 mt-1">Masukkan email Anda untuk menerima kode verifikasi.</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('forgot-password.send-otp') }}" class="space-y-4">
                @csrf
                <div>
                    <input type="email" name="email" placeholder="Masukkan Email" required
                        class="w-full px-4 py-3 text-sm border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 bg-gray-50 focus:bg-white text-gray-700">
                </div>
                
                <button type="submit" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 rounded-xl transition duration-200 text-sm shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Kirim OTP
                </button>
            </form>
        </div>
    </div>
</body>
</html>