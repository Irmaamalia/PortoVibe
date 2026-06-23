<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | PortoVibe</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root{
            --bg:#0b1120;
            --card:#161f2f;
            --input:#1f2937;
            --border:#334155;
            --text:#f8fafc;
            --muted:#94a3b8;
            --accent:#ef4444;
        }

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'DM Sans',sans-serif;
            background:linear-gradient(135deg,#020617,#0f172a,#1e293b);
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            color:var(--text);
            overflow:hidden;
        }

        .blob{
            position:fixed;
            border-radius:50%;
            filter:blur(90px);
            opacity:.18;
            z-index:0;
        }

        .blob-1{
            width:450px;
            height:450px;
            background:#ef4444;
            top:-120px;
            right:-120px;
        }

        .blob-2{
            width:350px;
            height:350px;
            background:#2563eb;
            left:-100px;
            bottom:-120px;
        }

        .card{
            position:relative;
            z-index:2;
            width:430px;
            background:rgba(22,31,47,.92);
            backdrop-filter:blur(18px);
            border:1px solid rgba(255,255,255,.08);
            border-radius:18px;
            padding:35px;
            box-shadow:0 20px 60px rgba(0,0,0,.45);
        }

        .serif{
            font-family:'DM Serif Display',serif;
        }

        label{
            color:#cbd5e1;
            font-size:.85rem;
        }

        .input-field{
            width:100%;
            margin-top:8px;
            padding:12px 15px;
            border-radius:10px;
            border:1px solid var(--border);
            background:var(--input);
            color:white;
            outline:none;
            transition:.3s;
        }

        .input-field:focus{
            border-color:var(--accent);
            box-shadow:0 0 0 3px rgba(239,68,68,.15);
        }

        .btn-primary{
            width:100%;
            padding:13px;
            margin-top:24px;
            border:none;
            border-radius:10px;
            background:#ef4444;
            color:white;
            font-weight:600;
            cursor:pointer;
            transition:.3s;
        }

        .btn-primary:hover{
            background:#dc2626;
        }

        .info{
            color:var(--muted);
            font-size:.9rem;
            margin:20px 0;
            line-height:1.6;
        }

        a{
            color:#f87171;
            text-decoration:none;
        }

        a:hover{
            color:white;
        }
    </style>
</head>

<body>

<div class="blob blob-1"></div>
<div class="blob blob-2"></div>

<div class="card">

    <div class="text-center mb-8">
        <h1 class="serif text-4xl">
            Porto<span class="text-red-500">Vibe</span>
        </h1>

        <p class="text-gray-400 mt-2">
            Reset Password
        </p>
    </div>

    <div class="info">
        Lupa password? Masukkan alamat email yang terdaftar. Kami akan mengirimkan tautan untuk mengatur ulang password akun Anda.
    </div>

    <!-- Status -->
    <x-auth-session-status class="mb-4 text-green-400" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div>
            <label>Email</label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                class="input-field"
                placeholder="email@example.com">

            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
        </div>

        <button class="btn-primary">
            Kirim Link Reset Password
        </button>

        <div class="text-center mt-6">
            <a href="{{ route('login') }}">
                ← Kembali ke Login
            </a>
        </div>

    </form>

</div>

</body>
</html>