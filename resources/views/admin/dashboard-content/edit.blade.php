<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Dashboard - SMKN 4 TASIKMALAYA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #1e293b;
        }

        header {
            background: #123b70;
            color: white;
            padding: 15px 6%;
            display: flex;
            align-items: center;
            gap: 13px;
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

        .header-text h2 {
            font-size: 22px;
        }

        header p {
            font-size: 13px;
            margin-top: 5px;
        }

        .container {
            max-width: 1000px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .judul-halaman {
            margin-bottom: 25px;
        }

        .judul-halaman h1 {
            color: #123b70;
            margin-bottom: 8px;
        }

        .judul-halaman p {
            color: #64748b;
        }

        .form-box {
            background: white;
            padding: 28px;
            border-radius: 14px;
            margin-bottom: 22px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .form-box h2 {
            color: #123b70;
            font-size: 20px;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #e2e8f0;
        }

        .field {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #334155;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }

        input:focus, textarea:focus {
            border-color: #2678bd;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
            line-height: 1.6;
        }

        .item-box {
            background: #f8fafc;
            padding: 18px;
            border-radius: 10px;
            margin-bottom: 18px;
            border: 1px solid #e2e8f0;
        }

        .item-box h3 {
            color: #2678bd;
            margin-bottom: 15px;
            font-size: 16px;
        }

        .tombol {
            display: inline-block;
            padding: 12px 22px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            font-size: 14px;
        }

        .simpan {
            background: #123b70;
            color: white;
        }

        .kembali {
            background: #e2e8f0;
            color: #334155;
            margin-left: 8px;
        }

        .simpan:hover {
            background: #2678bd;
        }

        .pesan {
            background: #dcfce7;
            color: #166534;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }

        @media(max-width: 600px) {
            header {
                padding: 15px 4%;
            }

            .header-logos img {
                width: 38px;
                height: 38px;
            }

            .header-text h2 {
                font-size: 15px;
            }

            .header-text p {
                font-size: 11px;
            }

            .form-box {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<header>

    <div class="header-logos">
        <img src="{{ asset('images/LOGO SMK.png') }}" alt="Logo SMKN 4">
        <img src="{{ asset('images/logo.pplg.png') }}" alt="Logo PPLG">
    </div>

    <div class="header-text">
        <h2>SMKN 4 TASIKMALAYA</h2>
        <p>Halaman Admin - Edit Isi Dashboard</p>
    </div>

</header>

<div class="container">

    <div class="judul-halaman">
        <h1>Kelola Dashboard</h1>
        <p>Ubah informasi yang ditampilkan pada halaman Dashboard pengunjung.</p>
    </div>

    @if(session('success'))
        <div class="pesan">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="pesan" style="background:#fee2e2;color:#991b1b;">
            Ada data yang belum benar. Silakan periksa kembali.
        </div>
    @endif

    <form action="{{ route('admin.dashboard-content.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-box">
            <h2>1. Bagian Pembuka</h2>

            @foreach(['hero_label' => 'Label Pembuka', 'hero_judul' => 'Judul Pembuka', 'hero_deskripsi' => 'Deskripsi Pembuka'] as $key => $label)
                <div class="field">
                    <label>{{ $label }}</label>
                    <textarea name="konten[{{ $key }}]">{{ old('konten.'.$key, $konten[$key] ?? '') }}</textarea>
                </div>
            @endforeach
        </div>

        <div class="form-box">
            <h2>2. Mengenal Jurusan PPLG</h2>

            @foreach(['intro_judul' => 'Judul Bagian', 'intro_subjudul' => 'Subjudul', 'intro_heading' => 'Judul Penjelasan'] as $key => $label)
                <div class="field">
                    <label>{{ $label }}</label>
                    <input type="text" name="konten[{{ $key }}]" value="{{ old('konten.'.$key, $konten[$key] ?? '') }}">
                </div>
            @endforeach

            @foreach($konten['intro_paragraf'] as $i => $paragraf)
                <div class="field">
                    <label>Paragraf {{ $i + 1 }}</label>
                    <textarea name="konten[intro_paragraf][{{ $i }}]">{{ old('konten.intro_paragraf.'.$i, $paragraf) }}</textarea>
                </div>
            @endforeach
        </div>

        <div class="form-box">
            <h2>3. Materi Pembelajaran</h2>

            @foreach(['materi_judul' => 'Judul Bagian', 'materi_subjudul' => 'Subjudul'] as $key => $label)
                <div class="field">
                    <label>{{ $label }}</label>
                    <input type="text" name="konten[{{ $key }}]" value="{{ old('konten.'.$key, $konten[$key] ?? '') }}">
                </div>
            @endforeach

            @foreach($konten['materi'] as $i => $item)
                <div class="item-box">
                    <h3>Materi {{ $i + 1 }}</h3>

                    <div class="field">
                        <label>Ikon</label>
                        <input type="text" name="konten[materi][{{ $i }}][icon]" value="{{ old('konten.materi.'.$i.'.icon', $item['icon']) }}">
                    </div>

                    <div class="field">
                        <label>Nama Materi</label>
                        <input type="text" name="konten[materi][{{ $i }}][judul]" value="{{ old('konten.materi.'.$i.'.judul', $item['judul']) }}">
                    </div>

                    <div class="field">
                        <label>Deskripsi Materi</label>
                        <textarea name="konten[materi][{{ $i }}][deskripsi]">{{ old('konten.materi.'.$i.'.deskripsi', $item['deskripsi']) }}</textarea>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="form-box">
            <h2>4. Tujuan Jurusan</h2>

            @foreach(['tujuan_judul' => 'Judul Bagian', 'tujuan_subjudul' => 'Subjudul', 'tujuan_heading' => 'Judul Daftar Tujuan'] as $key => $label)
                <div class="field">
                    <label>{{ $label }}</label>
                    <input type="text" name="konten[{{ $key }}]" value="{{ old('konten.'.$key, $konten[$key] ?? '') }}">
                </div>
            @endforeach

            @foreach($konten['tujuan'] as $i => $item)
                <div class="field">
                    <label>Tujuan {{ $i + 1 }}</label>
                    <textarea name="konten[tujuan][{{ $i }}]">{{ old('konten.tujuan.'.$i, $item) }}</textarea>
                </div>
            @endforeach
        </div>

        <div class="form-box">
            <h2>5. Kompetensi yang Dikembangkan</h2>

            @foreach(['kompetensi_judul' => 'Judul Bagian', 'kompetensi_subjudul' => 'Subjudul'] as $key => $label)
                <div class="field">
                    <label>{{ $label }}</label>
                    <input type="text" name="konten[{{ $key }}]" value="{{ old('konten.'.$key, $konten[$key] ?? '') }}">
                </div>
            @endforeach

            @foreach($konten['kompetensi'] as $i => $item)
                <div class="item-box">
                    <h3>Kompetensi {{ $i + 1 }}</h3>

                    <div class="field">
                        <label>Ikon</label>
                        <input type="text" name="konten[kompetensi][{{ $i }}][icon]" value="{{ old('konten.kompetensi.'.$i.'.icon', $item['icon']) }}">
                    </div>

                    <div class="field">
                        <label>Nama Kompetensi</label>
                        <input type="text" name="konten[kompetensi][{{ $i }}][judul]" value="{{ old('konten.kompetensi.'.$i.'.judul', $item['judul']) }}">
                    </div>

                    <div class="field">
                        <label>Deskripsi</label>
                        <textarea name="konten[kompetensi][{{ $i }}][deskripsi]">{{ old('konten.kompetensi.'.$i.'.deskripsi', $item['deskripsi']) }}</textarea>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="form-box">
            <h2>6. Prospek Lulusan PPLG</h2>

            @foreach(['karier_judul' => 'Judul Bagian', 'karier_subjudul' => 'Subjudul'] as $key => $label)
                <div class="field">
                    <label>{{ $label }}</label>
                    <input type="text" name="konten[{{ $key }}]" value="{{ old('konten.'.$key, $konten[$key] ?? '') }}">
                </div>
            @endforeach

            @foreach($konten['karier'] as $i => $item)
                <div class="item-box">
                    <h3>Karier {{ $i + 1 }}</h3>

                    <div class="field">
                        <label>Nama Karier</label>
                        <input type="text" name="konten[karier][{{ $i }}][judul]" value="{{ old('konten.karier.'.$i.'.judul', $item['judul']) }}">
                    </div>

                    <div class="field">
                        <label>Deskripsi</label>
                        <textarea name="konten[karier][{{ $i }}][deskripsi]">{{ old('konten.karier.'.$i.'.deskripsi', $item['deskripsi']) }}</textarea>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="form-box">
            <h2>7. Mengapa Memilih PPLG?</h2>

            @foreach(['alasan_judul' => 'Judul Bagian', 'alasan_subjudul' => 'Subjudul'] as $key => $label)
                <div class="field">
                    <label>{{ $label }}</label>
                    <input type="text" name="konten[{{ $key }}]" value="{{ old('konten.'.$key, $konten[$key] ?? '') }}">
                </div>
            @endforeach

            @foreach($konten['alasan'] as $i => $item)
                <div class="field">
                    <label>Paragraf {{ $i + 1 }}</label>
                    <textarea name="konten[alasan][{{ $i }}]">{{ old('konten.alasan.'.$i, $item) }}</textarea>
                </div>
            @endforeach
        </div>

        <div class="form-box">
            <h2>8. Bagian Penutup</h2>

            @foreach(['penutup_judul' => 'Judul Penutup', 'penutup_deskripsi' => 'Deskripsi Penutup'] as $key => $label)
                <div class="field">
                    <label>{{ $label }}</label>
                    <textarea name="konten[{{ $key }}]">{{ old('konten.'.$key, $konten[$key] ?? '') }}</textarea>
                </div>
            @endforeach
        </div>

        <button type="submit" class="tombol simpan">
            Simpan Perubahan
        </button>

        <a href="{{ route('admin.dashboard') }}" class="tombol kembali">
            Kembali
        </a>

    </form>

</div>

</body>
</html>
```