<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>

  <style>
    :root {
      --ink:#0f0e0d;
      --cream:#f5f0e8;
      --warm:#e8dfd0;
      --accent:#c8442a;
      --muted:#8a7f74;
    }

    *{
      box-sizing:border-box;
      margin:0;
      padding:0;
    }

    body{
      font-family:'DM Sans',sans-serif;
      background:var(--cream);
      color:var(--ink);
      min-height:100vh;
      overflow-x:hidden;
    }

    body::before{
      content:'';
      position:fixed;
      inset:0;
      background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
      pointer-events:none;
      z-index:0;
    }

    .blob{
      position:fixed;
      border-radius:50%;
      filter:blur(90px);
      opacity:0.18;
      pointer-events:none;
      z-index:0;
    }

    .blob-1{
      width:520px;
      height:520px;
      background:#c8442a;
      top:-160px;
      right:-120px;
    }

    .blob-2{
      width:380px;
      height:380px;
      background:#4a3728;
      bottom:-100px;
      left:-80px;
    }

    .card{
      background:#fffdfb;
      border:1.5px solid var(--warm);
      border-radius:2px;
      box-shadow:8px 8px 0 var(--warm),0 24px 60px rgba(0,0,0,0.08);
    }

    .input-field{
      width:100%;
      background:var(--cream);
      border:1.5px solid var(--warm);
      border-radius:2px;
      padding:0.7rem 1rem;
      font-size:0.9rem;
      outline:none;
    }

    .input-field:focus{
      border-color:var(--accent);
      background:#fff;
    }

    .btn-primary{
      width:100%;
      background:var(--ink);
      color:var(--cream);
      border:none;
      padding:0.75rem;
      font-weight:600;
      cursor:pointer;
      box-shadow:4px 4px 0 var(--accent);
    }

    .btn-primary:hover{
      background:var(--accent);
    }

    .serif{
      font-family:'DM Serif Display',serif;
    }

    label{
      font-size:0.78rem;
      color:var(--muted);
    }

    .eye-btn{
      position:absolute;
      right:0.75rem;
      top:50%;
      transform:translateY(-50%);
      background:none;
      border:none;
      cursor:pointer;
    }
  </style>
</head>

<body class="flex items-center justify-center min-h-screen p-6 relative">

<div class="blob blob-1"></div>
<div class="blob blob-2"></div>

<div class="relative z-10 w-full max-w-md">

  <div class="mb-8 text-center">
    <p class="serif text-3xl tracking-tight">
        Porto<span style="color:var(--accent)">Vibe</span>
    </p>

    <p style="font-size:0.78rem;color:var(--muted);margin-top:4px;">
        Buat akun baru
    </p>
    </div>

 <div class="card p-8">

    <h2 class="serif text-2xl mb-2">Daftar Akun</h2>

    <p style="font-size:0.85rem;color:var(--muted);margin-bottom:1.5rem;">
        Buat akun baru dan mulai bangun portofolio profesionalmu.
    </p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Nama -->
        <div class="mb-4">
            <label>Nama Lengkap</label>

            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                class="input-field mt-2"
                placeholder="Masukkan nama lengkap"
                required
                autofocus
            >

            @error('name')
                <p class="text-red-500 text-sm mt-1">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Email -->
        <div class="mb-4">
            <label>Email</label>

            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="input-field mt-2"
                placeholder="kamu@email.com"
                required
            >

            @error('email')
                <p class="text-red-500 text-sm mt-1">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label>Kata Sandi</label>

            <div class="relative mt-2">
                <input
                    id="registerPass"
                    type="password"
                    name="password"
                    class="input-field pr-10"
                    placeholder="Minimal 8 karakter"
                    required
                >

                <button
                    type="button"
                    class="eye-btn"
                    onclick="togglePass('registerPass', this)"
                >
                    👁
                </button>
            </div>

            @error('password')
                <p class="text-red-500 text-sm mt-1">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Konfirmasi Password -->
        <div class="mb-6">
            <label>Konfirmasi Kata Sandi</label>

            <div class="relative mt-2">
                <input
                    id="confirmPass"
                    type="password"
                    name="password_confirmation"
                    class="input-field pr-10"
                    placeholder="Ulangi kata sandi"
                    required
                >

                <button
                    type="button"
                    class="eye-btn"
                    onclick="togglePass('confirmPass', this)"
                >
                    👁
                </button>
            </div>
        </div>

        <!-- Tombol Register -->
        <button type="submit" class="btn-primary mb-4">
            Daftar →
        </button>

        <!-- Link Login -->
        <p class="text-center text-sm text-gray-500">
            Sudah punya akun?
            <a
                href="{{ route('login') }}"
                class="font-semibold"
                style="color:var(--accent);"
            >
                Masuk
            </a>
        </p>

    </form>

</div>

  </div>

</div>

<script>
function togglePass(id, btn) {
  const inp = document.getElementById(id);
  inp.type = inp.type === 'password' ? 'text' : 'password';
}
</script>

</body>
</html>

