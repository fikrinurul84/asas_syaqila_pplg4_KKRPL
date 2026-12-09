<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Guru - Admin</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            padding: 35px 20px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,.07);
        }

        h1 {
            color: #123f7a;
            margin-bottom: 10px;
        }

        .description {
            color: #64748b;
            margin-bottom: 28px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #334155;
        }

        input, textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            margin-bottom: 20px;
            outline: none;
        }

        input:focus, textarea:focus {
            border-color: #1763ad;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: -15px;
            margin-bottom: 15px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        button, .back {
            padding: 12px 20px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        button {
            background: #1763ad;
            color: white;
        }

        .back {
            background: #e2e8f0;
            color: #334155;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Tambah Data Guru</h1>

    <p class="description">
        Silakan masukkan informasi guru yang mengajar di jurusan PPLG.
    </p>

    <form action="{{ route('admin.guru.store') }}" method="POST">
        @csrf

        <label for="nama_guru">Nama Lengkap Guru</label>
        <input
            type="text"
            id="nama_guru"
            name="nama_guru"
            value="{{ old('nama_guru') }}"
            placeholder="Masukkan nama lengkap guru"
            required
        >
        @error('nama_guru')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="nip">NIP</label>
        <input
            type="text"
            id="nip"
            name="nip"
            value="{{ old('nip') }}"
            placeholder="Masukkan NIP guru (opsional)"
        >
        @error('nip')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="mata_pelajaran">Mata Pelajaran</label>
        <input
            type="text"
            id="mata_pelajaran"
            name="mata_pelajaran"
            value="{{ old('mata_pelajaran') }}"
            placeholder="Contoh: Pemrograman Web"
            required
        >
        @error('mata_pelajaran')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="email">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="Masukkan email guru (opsional)"
        >
        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="alamat">Alamat</label>
        <textarea
            id="alamat"
            name="alamat"
            placeholder="Masukkan alamat guru (opsional)"
        >{{ old('alamat') }}</textarea>
        @error('alamat')
            <div class="error">{{ $message }}</div>
        @enderror

        <div class="buttons">
            <button type="submit">Simpan Data Guru</button>

            <a href="{{ route('admin.guru.index') }}" class="back">
                Kembali
            </a>
        </div>

    </form>

</div>

</body>
</html>
