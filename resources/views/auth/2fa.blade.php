<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Google Authenticator - WBS Kota Bandung</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-lg shadow-sm border border-slate-200 p-8">
        <div class="text-center mb-5">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-lg bg-[#00559B] text-white font-bold text-xl mb-3">
                2FA
            </div>
            <h1 class="text-xl font-bold text-slate-800">Google Authenticator</h1>
            <p class="text-sm text-slate-500 mt-1">
                @if ($isSetup)
                    Pindai QR Code di bawah ini menggunakan aplikasi <b>Google Authenticator</b> untuk akun <b>{{ $email }}</b>
                @else
                    Masukkan 6 digit kode dari aplikasi <b>Google Authenticator</b> untuk <b>{{ $email }}</b>
                @endif
            </p>
        </div>

        @if ($isSetup && $qrUrl)
            <div class="mb-5 p-4 bg-slate-50 border border-slate-200 rounded-lg text-center">
                <img src="{{ $qrUrl }}" alt="QR Code Google Authenticator" class="mx-auto w-44 h-44 rounded border border-slate-200 bg-white p-1">
                <div class="mt-3 text-xs text-slate-500">Atau masukkan kode manual:</div>
                <div class="mt-1 font-mono text-sm font-bold text-[#00559B] select-all">{{ $secret }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-50 border border-red-200 text-red-700 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.2fa.verify') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kode 6 Digit Authenticator</label>
                <input type="text" name="otp" maxlength="6" inputmode="numeric" pattern="[0-9]{6}" required autofocus
                    placeholder="123456"
                    class="w-full px-3 py-2.5 text-center tracking-[0.4em] font-mono text-lg border border-slate-300 rounded focus:outline-none focus:ring-2 focus:ring-[#00559B]">
            </div>
            <button type="submit" class="w-full py-2.5 bg-[#00559B] hover:bg-[#003F75] text-white font-medium rounded transition">
                Verifikasi &amp; Masuk
            </button>
        </form>

        <div class="mt-4 text-center text-xs text-slate-500">
            <a href="{{ route('login') }}" class="hover:underline">Kembali ke Login</a>
        </div>
    </div>
</body>
</html>
