<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Account</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body{
            background:#f4f3f7;
            font-family:Inter,sans-serif;
        }

        .warning-box{
            background:#fef2f2;
            border:1px solid #fecaca;
            border-radius:14px;
            padding:18px;
        }

        .input{
            width:100%;
            padding:12px 16px;
            border-radius:12px;
            border:1px solid #d1d5db;
            outline:none;
            transition:.25s;
        }

        .input:focus{
            border-color:#dc2626;
            box-shadow:0 0 0 4px rgba(220,38,38,.15);
        }

        .btn-delete{
            background:linear-gradient(135deg,#dc2626,#ef4444);
            color:white;
            padding:12px 26px;
            border-radius:12px;
            font-weight:600;
            transition:.3s;
        }

        .btn-delete:hover{
            transform:translateY(-2px);
            box-shadow:0 12px 30px rgba(220,38,38,.25);
        }

        .error{
            color:#dc2626;
            font-size:13px;
            margin-top:6px;
        }
    </style>

</head>

<body>

<section class="space-y-6">

    <!-- Warning -->
    <div class="warning-box">

        <div class="flex gap-3">

            <div class="w-12 h-12 rounded-xl bg-red-100 flex items-center justify-center">

                🗑️

            </div>

            <div>

                <h3 class="font-semibold text-red-700">
                    Hapus Akun
                </h3>

                <p class="text-sm text-red-600 mt-2 leading-relaxed">
                    Setelah akun dihapus, seluruh data, template,
                    histori, dan informasi akun akan hilang secara permanen
                    dan tidak dapat dikembalikan lagi.
                </p>

            </div>

        </div>

    </div>

    <!-- Button -->
    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal','confirm-user-deletion')"
        class="btn-delete">

        {{ __('Delete Account') }}

    </x-danger-button>

    <!-- Modal -->
    <x-modal
        name="confirm-user-deletion"
        :show="$errors->userDeletion->isNotEmpty()"
        focusable>

        <form
            method="POST"
            action="{{ route('profile.destroy') }}"
            class="p-8">

            @csrf
            @method('DELETE')

            <div class="flex items-center gap-4 mb-5">

                <div class="w-14 h-14 rounded-2xl bg-red-100 flex items-center justify-center text-2xl">
                    ⚠️
                </div>

                <div>

                    <h2 class="text-xl font-bold text-gray-800">
                        Hapus Akun?
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Tindakan ini tidak dapat dibatalkan.
                    </p>

                </div>

            </div>

            <p class="text-gray-600 leading-relaxed">
                Setelah akun dihapus, semua data akan dihapus secara permanen.
                Masukkan password Anda untuk mengonfirmasi penghapusan akun.
            </p>

            <div class="mt-6">

                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Password
                </label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="Masukkan password"
                    class="input">

                @error('password','userDeletion')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>

            <div class="mt-8 flex justify-end gap-3">

                <x-secondary-button
                    x-on:click="$dispatch('close')">

                    {{ __('Cancel') }}

                </x-secondary-button>

                <x-danger-button class="btn-delete">

                    {{ __('Delete Account') }}

                </x-danger-button>

            </div>

        </form>

    </x-modal>

</section>

</body>
</html>