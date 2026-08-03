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
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Verifikasi OTP</h2>
                <p class="text-sm text-gray-500 mt-1">Masukkan 6 digit kode yang telah dikirimkan ke email Anda.</p>
            </div>
            <form method="POST" action="{{ route('otp.verify') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Kode OTP</label>
                    <input type="text" name="otp" maxlength="6" required placeholder="******"
                    class="w-full px-4 py-3 text-center text-lg font-bold tracking-[0.5em] border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 bg-gray-50 focus:bg-white text-gray-800 placeholder-gray-300">
                </div>
                <button type="submit" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 rounded-xl transition duration-200 text-sm shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 mt-2">
                    Verifikasi
                </button>
            </form>
            <div class="text-center mt-6">
                <p class="text-xs text-gray-500">
                    Tidak menerima kode? 
                    <form action="{{ route('password.resendOtp') }}" method="POST">
                        @csrf
                        <input type="hidden" name="email" value="{{ session('email') }}">
                        <button type="submit"
                            class="text-blue-600 hover:underline font-medium">
                            Kirim Ulang
                        </button>
                    </form>
                </p>
                @if(session('success'))
                    <div class="text-green-600 text-sm mt-2">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="text-red-600 text-sm mt-2">
                        {{ session('error') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>