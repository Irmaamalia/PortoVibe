<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification | PortoVibe</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body{
            font-family:'DM Sans',sans-serif;
            background:linear-gradient(135deg,#020617,#0f172a,#1e293b);
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            overflow:hidden;
            color:#f8fafc;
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
            width:440px;
            position:relative;
            z-index:2;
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

        .btn-primary{
            width:100%;
            padding:12px;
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

        .link{
            color:#f87171;
            text-decoration:none;
        }

        .link:hover{
            color:#fb7185;
        }
    </style>
</head>

<body>

<div class="blob blob-1"></div>
<div class="blob blob-2"></div>

<div class="card">

    <div class="text-center mb-6">
        <h1 class="serif text-4xl">
            Porto<span class="text-red-500">Vibe</span>
        </h1>
        <p class="text-gray-400 mt-2">Email Verification</p>
    </div>

    <!-- Message -->
    <div class="text-sm text-gray-300 mb-4">
        Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.
    </div>

    <!-- Status -->
    @if (session('status') == 'verification-link-sent')
        <div class="text-sm text-green-400 mb-4 font-medium">
            A new verification link has been sent to your email address.
        </div>
    @endif

    <div class="flex flex-col gap-3 mt-6">

        <!-- Resend Email -->
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-primary">
                Resend Verification Email
            </button>
        </form>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="link text-sm underline text-center w-full">
                Log Out
            </button>
        </form>

    </div>

</div>

</body>
</html>