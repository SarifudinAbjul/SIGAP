<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') . ' - ' . 'Daftar' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Space Grotesk', 'sans-serif'],
                        body: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --primary: #0F766E;
            --primary-light: #14B8A6;
            --primary-lighter: #99F6E4;
            --primary-dark: #115E59;
            --accent: #D97706;
            --accent-light: #FBBF24;
            --bg: #F0FDFA;
            --card: #FFFFFF;
            --text: #1E293B;
            --muted: #64748B;
            --border: #D1E7E4;
            --risk-low: #059669;
            --risk-medium: #D97706;
            --risk-high: #DC2626;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
            background: var(--bg);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Space Grotesk', sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.4;
            pointer-events: none;
            animation: blobMove 20s infinite alternate ease-in-out;
        }

        .blob-1 {
            width: 600px;
            height: 600px;
            background: var(--primary-lighter);
            top: -150px;
            right: -150px;
        }

        .blob-2 {
            width: 500px;
            height: 500px;
            background: rgba(251, 191, 36, 0.3);
            bottom: -100px;
            left: -100px;
            animation-delay: -5s;
        }

        @keyframes blobMove {
            0% { transform: translate(0, 0) scale(1) rotate(0deg); }
            33% { transform: translate(30px, -50px) scale(1.1) rotate(10deg); }
            66% { transform: translate(-20px, 20px) scale(0.9) rotate(-5deg); }
            100% { transform: translate(10px, -20px) scale(1.05) rotate(5deg); }
        }

        .card {
            background: var(--card);
            border-radius: 20px;
            border: 1px solid var(--border);
            box-shadow: 0 10px 30px rgba(15, 118, 110, 0.05);
        }

        .input-field {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid var(--border);
            border-radius: 12px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #fff;
            color: var(--text);
        }

        .input-field:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 4px rgba(20, 184, 166, 0.1);
        }

        .input-field::placeholder {
            color: #94A3B8;
        }

        .field-label {
            display: block;
            font-weight: 600;
            font-size: 0.875rem;
            color: var(--text);
            margin-bottom: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            color: #fff;
            border: none;
            padding: 14px 28px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Space Grotesk', sans-serif;
            box-shadow: 0 8px 20px rgba(15, 118, 110, 0.25);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(15, 118, 110, 0.35);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .invalid-feedback {
            color: var(--risk-high);
            font-size: 0.8rem;
            font-weight: 500;
            margin-top: 4px;
        }
    </style>
</head>

<body>
    <div class="min-h-screen flex items-center justify-center px-4 py-10 relative">
        <div class="blob blob-1" style="top:-200px;right:-200px;"></div>
        <div class="blob blob-2"></div>
        <div class="card p-8 sm:p-10 w-full max-w-md relative z-10 shadow-2xl">
            <a href="{{ url('/') }}" class="text-sm text-gray-400 hover:text-teal-700 mb-8 inline-flex items-center gap-2 transition font-semibold">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
            <div class="flex items-center gap-2 mb-3 mt-4">
                <i class="fa-solid fa-shield-virus text-2xl" style="color:var(--primary)"></i>
                <span class="font-display font-bold text-xl" style="color:var(--primary)">{{ config('app.name') }}</span>
            </div>
            <h2 class="font-display text-3xl font-bold mb-2">Daftar Akun Penduduk</h2>
            <p class="text-sm text-gray-500 mb-8">Buat akun untuk menyimpan data skrining Anda</p>

            <form method="POST" action="{{ route('register') }}" autocomplete="off">
                @csrf

                <div class="mb-4">
                    <label class="field-label">Nama Lengkap</label>
                    <input id="name" type="text" class="input-field @error('name') border-red-400 @enderror" name="name" value="{{ old('name') }}" placeholder="Nama sesuai KTP" required autocomplete="name" autofocus>
                    @error('name')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="field-label">Email</label>
                    <input id="email" type="email" class="input-field @error('email') border-red-400 @enderror" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autocomplete="email">
                    @error('email')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="field-label">No. HP</label>
                    <input id="phone" type="text" class="input-field @error('phone') border-red-400 @enderror" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" required>
                    @error('phone')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="field-label">Kata Sandi</label>
                    <input id="password" type="password" class="input-field @error('password') border-red-400 @enderror" name="password" placeholder="Minimal 8 karakter" required minlength="8" autocomplete="new-password">
                    @error('password')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="field-label">Konfirmasi Kata Sandi</label>
                    <input id="password-confirm" type="password" class="input-field" name="password_confirmation" placeholder="Ulangi kata sandi" required autocomplete="new-password">
                </div>

                <button type="submit" class="btn-primary w-full text-center !rounded-xl">Daftar</button>
            </form>

            <p class="text-sm text-center text-gray-500 mt-8">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold hover:underline" style="color:var(--primary)">Masuk di sini</a>
            </p>
        </div>
    </div>
</body>

</html>
