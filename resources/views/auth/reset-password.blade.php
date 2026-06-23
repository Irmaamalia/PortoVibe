<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | PortoVibe</title>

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
            bottom:-120px;
            left:-100px;
        }

        .card{
            position:relative;
            z-index:2;
            width:440px;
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
            display:block;
            color:#cbd5e1;
            font-size:.85rem;
            margin-bottom:8px;
        }

        .input-field{
            width:100%;
            padding:12px 15px;
            border-radius:10px;
            border:1px solid var(--border);
            background:var(--input);
            color:white;
            outline:none;
            transition:.3s;
        }

        .input-field:focus{
            border-color:#ef4444;
            box-shadow:0 0 0 3px rgba(239,68,68,.15);
        }

        .btn-primary{
            width:100%;
            margin-top:25px;
            padding:13px;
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

        .error{
            color:#f87171;
            font-size:.85rem;
            margin-top:6px;
        }

        .eye-btn{
            position:absolute;
            right:14px;
            top:50%;
            transform:translateY(-50%);
            background:none;
            border:none;
            color:#94a3b8;
            cursor:pointer;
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

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email -->
        <div class="mb-5">
            <label>Email</label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email', $request->email) }}"
                required
                autofocus
                autocomplete="username"
                class="input-field"
                placeholder="email@example.com">

            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-5">
            <label>Password Baru</label>

            <div class="relative">
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    class="input-field pr-10"
                    placeholder="••••••••">

                <button
                    type="button"
                    class="eye-btn"
                    onclick="togglePassword('password')">
                    👁
                </button>
            </div>

            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Konfirmasi Password -->
        <div>
            <label>Konfirmasi Password</label>

            <div class="relative">

                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    class="input-field pr-10"
                    placeholder="••••••••">

                <button
                    type="button"
                    class="eye-btn"
                    onclick="togglePassword('password_confirmation')">
                    👁
                </button>

            </div>

            @error('password_confirmation')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn-primary">
            Reset Password
        </button>

        <div class="text-center mt-6">
            <a href="{{ route('login') }}"
               class="text-red-400 hover:text-red-300">
                ← Kembali ke Login
            </a>
        </div>

    </form>

</div>

<script>
function togglePassword(id){
    const input=document.getElementById(id);
    input.type=input.type==='password'?'text':'password';
}
</script>

</body>
</html>