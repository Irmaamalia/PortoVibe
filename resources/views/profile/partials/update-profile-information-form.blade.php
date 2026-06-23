<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Information</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body{
            background:#f4f3f7;
            font-family:Inter,sans-serif;
        }

        .input{
            width:100%;
            padding:12px 15px;
            border:1px solid #d1d5db;
            border-radius:12px;
            background:#fff;
            transition:.25s;
            outline:none;
        }

        .input:focus{
            border-color:#7c3aed;
            box-shadow:0 0 0 4px rgba(124,58,237,.12);
        }

        .btn-save{
            background:linear-gradient(135deg,#7c3aed,#8b5cf6);
            color:#fff;
            padding:12px 28px;
            border-radius:12px;
            font-weight:600;
            transition:.3s;
        }

        .btn-save:hover{
            transform:translateY(-2px);
            box-shadow:0 10px 25px rgba(124,58,237,.25);
        }

        .success-box{
            background:#ecfdf5;
            color:#059669;
            border:1px solid #a7f3d0;
            padding:10px 14px;
            border-radius:10px;
            font-size:14px;
            margin-top:12px;
        }

        .verify-box{
            background:#f8fafc;
            border:1px solid #e2e8f0;
            border-radius:12px;
            padding:15px;
            margin-top:18px;
        }

        .error{
            color:#dc2626;
            font-size:13px;
            margin-top:6px;
        }

        label{
            font-size:14px;
            font-weight:600;
            color:#374151;
            margin-bottom:8px;
            display:block;
        }
    </style>

</head>

<body>

<div class="space-y-6">

    <!-- Verification Form -->
    <form id="send-verification"
          method="POST"
          action="{{ route('verification.send') }}">
        @csrf
    </form>

    <!-- Update Profile -->
    <form method="POST"
          action="{{ route('profile.update') }}"
          class="space-y-6">

        @csrf
        @method('PATCH')

        <!-- Name -->
        <div>

            <label for="name">
                Nama Lengkap
            </label>

            <input
                id="name"
                name="name"
                type="text"
                required
                autofocus
                autocomplete="name"
                value="{{ old('name',$user->name) }}"
                class="input">

            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror

        </div>

        <!-- Email -->
        <div>

            <label for="email">
                Email
            </label>

            <input
                id="email"
                name="email"
                type="email"
                required
                autocomplete="username"
                value="{{ old('email',$user->email) }}"
                class="input">

            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())

                <div class="verify-box">

                    <p class="text-sm text-gray-700">
                        Email Anda belum diverifikasi.
                    </p>

                    <button
                        form="send-verification"
                        class="mt-2 text-purple-600 hover:text-purple-700 underline font-medium">

                        Kirim ulang email verifikasi

                    </button>

                    @if(session('status') === 'verification-link-sent')

                        <div class="success-box">
                            Link verifikasi baru berhasil dikirim ke email Anda.
                        </div>

                    @endif

                </div>

            @endif

        </div>

        <!-- Button -->
        <div class="flex items-center gap-4">

            <button
                type="submit"
                class="btn-save">

                Simpan Perubahan

            </button>

            @if(session('status') === 'profile-updated')

                <p
                    x-data="{show:true}"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(()=>show=false,2000)"
                    class="text-green-600 font-medium">

                    ✓ Profil berhasil diperbarui

                </p>

            @endif

        </div>

    </form>

</div>

</body>
</html>