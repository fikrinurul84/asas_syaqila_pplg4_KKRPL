<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola About Saya - Admin</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #263445;
        }

        header {
            background: linear-gradient(135deg, #123f7a, #2563a6);
            color: white;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-logos {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .header-logos img {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        header h2 {
            font-size: 20px;
        }

        header a {
            color: white;
            text-decoration: none;
            background: #ffffff25;
            padding: 10px 16px;
            border-radius: 7px;
        }

        main {
            padding: 35px 5%;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        h1 {
            color: #123f7a;
            margin-bottom: 10px;
        }

        .description {
            color: #64748b;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 15px;
            outline: none;
        }

        input:focus, textarea:focus {
            border-color: #2563a6;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }

        .save-button {
            background: #16834a;
            color: white;
            border: none;
            padding: 13px 22px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 15px;
        }

        .save-button:hover {
            background: #116b3c;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }

        @media (max-width: 600px) {
            header h2 {
                font-size: 15px;
            }

            .header-logos img {
                width: 38px;
                height: 38px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="header-brand">

        <div class="header-logos">
            <img src="{{ asset('images/LOGO SMK.png') }}" alt="Logo SMKN 4">
            <img src="{{ asset('images/logo.pplg.png') }}" alt="Logo PPLG">
        </div>

        <h2>SMKN 4 TASIKMALAYA | ADMIN PPLG</h2>

    </div>

    <a href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>
</header>

<main>
    <div class="container">

        <h1>Kelola About Saya</h1>

        <p class="description">
            Atur informasi profil dan deskripsi website yang akan ditampilkan
            kepada pengunjung.
        </p>

        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="error">
                Periksa kembali data yang kamu masukkan.
            </div>
        @endif

        <form action="{{ route('admin.about.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama"
                    value="{{ old('nama', $about->nama) }}"
                    placeholder="Masukkan nama lengkap">
                @error('nama') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Kelas</label>
                <input type="text" name="kelas"
                    value="{{ old('kelas', $about->kelas) }}"
                    placeholder="Contoh: XI PPLG 1">
                @error('kelas') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Jurusan</label>
                <input type="text" name="jurusan"
                    value="{{ old('jurusan', $about->jurusan) }}"
                    placeholder="Pengembangan Perangkat Lunak dan Gim">
                @error('jurusan') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Nama Sekolah</label>
                <input type="text" name="sekolah"
                    value="{{ old('sekolah', $about->sekolah) }}"
                    placeholder="SMKN 4 TASIKMALAYA">
                @error('sekolah') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <input type="text" name="alamat"
                    value="{{ old('alamat', $about->alamat) }}"
                    placeholder="Masukkan alamat secara umum">
                @error('alamat') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Tentang Saya</label>
                <textarea name="tentang_saya"
                    placeholder="Ceritakan tentang diri kamu...">{{ old('tentang_saya', $about->tentang_saya) }}</textarea>
                @error('tentang_saya') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Tentang Website</label>
                <textarea name="tentang_website"
                    placeholder="Jelaskan tujuan pembuatan website ini...">{{ old('tentang_website', $about->tentang_website) }}</textarea>
                @error('tentang_website') <div class="error">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="save-button">
                Simpan Perubahan
            </button>

        </form>

    </div>
</main>

<footer>
    &copy; 2026 SMKN 4 TASIKMALAYA - PPLG
</footer>

</body>
</html>
```