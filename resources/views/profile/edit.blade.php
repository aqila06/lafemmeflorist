<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - LaFemme Florist</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #fdf6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .card {
            background: #ffffff;
            width: 100%;
            max-width: 420px;
            padding: 32px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(190, 90, 120, 0.12);
        }

        h2 {
            margin: 0 0 6px;
            color: #5c2a3a;
            text-align: center;
            font-size: 22px;
        }

        .subtitle {
            text-align: center;
            color: #8c6b75;
            font-size: 13px;
            margin-bottom: 24px;
        }

        .avatar-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }

        .avatar {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #f2c6d4;
        }

        .avatar-placeholder {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            background-color: #f9e6ec;
            color: #b05c76;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            text-align: center;
            border: 2px dashed #e5a3b8;
            padding: 10px;
        }

        .alert-success {
            background-color: #eafaf1;
            color: #1e8449;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
            border: 1px solid #b7e4c7;
        }

        .alert-error {
            background-color: #fdecea;
            color: #c0392b;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
            border: 1px solid #f5b7b1;
        }

        .alert-error ul {
            margin: 0;
            padding-left: 18px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #5c2a3a;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="file"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #e0c8d0;
            border-radius: 8px;
            font-size: 14px;
            color: #333;
            background: #fffafb;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #d16d8c;
            box-shadow: 0 0 0 3px rgba(209, 109, 140, 0.15);
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background-color: #d16d8c;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 6px;
        }

        .btn-submit:hover {
            background-color: #b85574;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 16px;
            font-size: 13px;
            color: #8c6b75;
            text-decoration: none;
        }

        .back-link:hover {
            color: #5c2a3a;
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="card">
        <h2>Edit Profil</h2>
        <div class="subtitle">LaFemme Florist</div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="avatar-wrapper">
                @if ($user->profile_photo)
                    <img src="{{ asset('storage/' . $user->profile_photo) }}" class="avatar" alt="Foto Profil">
                @else
                    <div class="avatar-placeholder">Belum ada foto</div>
                @endif
            </div>

            <div class="form-group">
                <label for="name">Nama</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="form-group">
                <label for="profile_photo">Foto Profil</label>
                <input type="file" id="profile_photo" name="profile_photo" accept="image/*">
            </div>

            <button type="submit" class="btn-submit">Simpan Profil</button>
        </form>

        @if ($user->profile_photo)
            <form action="{{ route('profile.photo.delete') }}" method="POST" style="margin-top: 10px;"
                onsubmit="return confirm('Yakin ingin menghapus foto profil?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                    style="width: 100%; padding: 10px; background: #fff; color: #c0392b; border: 1px solid #f5b7b1; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;">
                    Hapus Foto Profil
                </button>
            </form>
        @endif

        <a href="{{ url('/') }}" class="back-link">← Kembali ke Beranda</a>
    </div>
</body>

</html>