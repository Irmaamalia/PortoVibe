<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Password</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body{
            background:#f4f3f7;
            font-family:Inter,sans-serif;
        }

        .input{
            width:100%;
            padding:12px 16px;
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

        label{
            display:block;
            margin-bottom:8px;
            font-size:14px;
            font-weight:600;
            color:#374151;
        }

        .error{
            color:#dc2626;
            font-size:13px;
            margin-top:6px;
        }

        .password-tip{
            background:#eff6ff;
            border:1px solid #bfdbfe;
            border-radius:12px;
            padding:14px 16px;
            margin-bottom:22px;
        }
    </style>

</head>

<body>

<div class="space-y-6">

    <!-- Password Tips -->
    <div class="password-tip">
        <h3 class="font-semibold text-blue-700">
            Tips Keamanan
        </h3>

        <p class="text-sm text-blue-600 mt-1">
            Gunakan kombinasi huruf besar, huruf kecil, angka, dan simbol agar akun Anda lebih aman.
        </p>
    </div>

    <!-- Form -->
    <form method="POST"
          action="{{ route('password.update') }}"
          class="space-y-6">

        @csrf
        @method('PUT')

        <!-- Current Password -->
        <div>

            <label for="update_password_current_password">
                Password Saat Ini
            </label>

            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                autocomplete="current-password"
                class="input">

            @error('current_password','updatePassword')
                <p class="error">{{ $message }}</p>
            @enderror

        </div>

        <!-- New Password -->
        <div>

            <label for="update_password_password">
                Password Baru
            </label>

            <input
                id="update_password_password"
                name="password"
                type="password"
                autocomplete="new-password"
                class="input">

            @error('password','updatePassword')
                <p class="error">{{ $message }}</p>
            @enderror

        </div>

        <!-- Confirm Password -->
        <div>

            <label for="update_password_password_confirmation">
                Konfirmasi Password Baru
            </label>

            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                class="input">

            @error('password_confirmation','updatePassword')
                <p class="error">{{ $message }}</p>
            @enderror

        </div>

        <!-- Button -->
        <div class="flex items-center gap-4">

            <button
                type="submit"
                class="btn-save">

                Simpan Password

            </button>

            @if(session('status') === 'password-updated')

                <p
                    x-data="{show:true}"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(()=>show=false,2000)"
                    class="text-green-600 font-medium">

                    ✓ Password berhasil diperbarui

                </p>

            @endif

        </div>

    </form>

</div>

</body>
</html>