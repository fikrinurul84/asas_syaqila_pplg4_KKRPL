<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Saya - SMKN 4 TASIKMALAYA</title>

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
            line-height: 1.7;
        }

        header {
            background: #123b70;
            color: white;
            padding: 18px 6%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        .identitas {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .identitas img {
            width: 55px;
            height: 55px;
            object-fit: contain;
            background: transparent;
        }

        .identitas h2 {
            font-size: 18px;
        }

        .identitas p {
            font-size: 12px;
            margin-top: 3px;
        }

        nav {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        nav a:hover, nav a.aktif {
            color: #8de4ff;
        }

        .hero {
            background: linear-gradient(120deg, #123b70, #2678bd);
            color: white;
            padding: 55px 8%;
            text-align: center;
        }

        .hero h1 {
            font-size: 35px;
            margin-bottom: 10px;
        }

        .hero p {
            color: #dbeafe;
        }

        .container {
            max-width: 1050px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .judul {
            color: #123b70;
            margin-bottom: 20px;
            font-size: 25px;
        }

        .profil-card {
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .profil-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .foto-profil {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            background: #e1efff;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 15px;
            font-size: 48px;
            object-fit: contain;
        }

        .profil-header h2 {
            color: #123b70;
        }

        .profil-header p {
            color: #64748b;
        }

        .data-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .data-item {
            background: #f1f5f9;
            padding: 16px 20px;
            border-radius: 10px;
            border-left: 4px solid #2678bd;
        }

        .data-item span {
            display: block;
            color: #64748b;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .data-item strong {
            color: #123b70;
            font-size: 15px;
        }

        .cerita-card {
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-bottom: 22px;
        }

        .cerita-card h3 {
            color: #123b70;
            margin-bottom: 12px;
            font-size: 21px;
        }

        .cerita-card p {
            color: #475569;
            text-align: justify;
            margin-bottom: 12px;
            white-space: pre-line;
        }

        footer {
            background: #123b70;
            color: white;
            text-align: center;
            padding: 22px;
            margin-top: 60px;
            font-size: 13px;
        }

        @media (max-width: 650px) {
            header {
                justify-content: center;
            }

            nav {
                justify-content: center;
            }

            .data-grid {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="identitas">
        <img src="<?php echo e(asset('images/LOGO SMK.png')); ?>" alt="Logo Sekolah">
        <img src="<?php echo e(asset('images/logo.pplg.png')); ?>" alt="Logo PPLG">

        <div>
            <h2>SMKN 4 TASIKMALAYA</h2>
            <p>Pengembangan Perangkat Lunak dan Gim</p>
        </div>
    </div>

    <nav>
        <a href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
        <a href="<?php echo e(route('guru.index')); ?>">Data Guru</a>
        <a href="<?php echo e(route('about')); ?>" class="aktif">About </a>
    </nav>
</header>

<section class="hero">
    <h1>About</h1>
    <p>Mengenal lebih dekat profil pembuat website ini.</p>
</section>

<div class="container">

    <h2 class="judul">Identitas Saya</h2>

    <div class="profil-card">

        <div class="profil-header">
            <div class="foto-profil">👤</div>

            <h2><?php echo e($about?->nama ?: 'Nama Belum Diisi'); ?></h2>

            <p>Pelajar <?php echo e($about?->sekolah ?: 'SMKN 4 TASIKMALAYA'); ?></p>
        </div>

        <div class="data-grid">

            <div class="data-item">
                <span>Nama Lengkap</span>
                <strong><?php echo e($about?->nama ?: '-'); ?></strong>
            </div>

            <div class="data-item">
                <span>Kelas</span>
                <strong><?php echo e($about?->kelas ?: '-'); ?></strong>
            </div>

            <div class="data-item">
                <span>Jurusan</span>
                <strong><?php echo e($about?->jurusan ?: '-'); ?></strong>
            </div>

            <div class="data-item">
                <span>Sekolah</span>
                <strong><?php echo e($about?->sekolah ?: '-'); ?></strong>
            </div>

            <div class="data-item">
                <span>Alamat Tempat Tinggal</span>
                <strong><?php echo e($about?->alamat ?: '-'); ?></strong>
            </div>

        </div>
    </div>

</div>

<div class="container">

    <h2 class="judul">Tentang Saya</h2>

    <div class="cerita-card">
        <h3>Perkenalan Diri</h3>

        <p><?php echo e($about?->tentang_saya ?: 'Informasi tentang saya belum diisi.'); ?></p>
    </div>

    <h2 class="judul">Tentang Website</h2>

    <div class="cerita-card">
        <h3>Website Profil Jurusan PPLG</h3>

        <p><?php echo e($about?->tentang_website ?: 'Informasi tentang website belum diisi.'); ?></p>
    </div>

</div>

<footer>
    &copy; <?php echo e(date('Y')); ?> SMKN 4 TASIKMALAYA | Jurusan PPLG
</footer>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-syaqilanurul-laravel13\resources\views/about.blade.php ENDPATH**/ ?>