<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SMKN 4 TASIKMALAYA</title>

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
            background: #123f7a;
            color: white;
            padding: 20px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand img {
            width: 48px;
            height: 48px;
            object-fit: contain;
            background: transparent;
        }

        .brand h2 {
            font-size: 18px;
        }

        .brand p {
            font-size: 12px;
            margin-top: 5px;
            color: #dbeafe;
        }

        .logout button {
            background: #ef4444;
            border: none;
            padding: 11px 20px;
            border-radius: 7px;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .logout button:hover {
            background: #dc2626;
        }

        main {
            padding: 40px 6%;
        }

        .welcome {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
            margin-bottom: 25px;
        }

        .welcome h1 {
            color: #123f7a;
            margin-bottom: 12px;
        }

        .welcome p {
            color: #64748b;
            line-height: 1.7;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        .card h3 {
            color: #123f7a;
            margin-bottom: 12px;
        }

        .card p {
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        .card a {
            display: inline-block;
            background: #1763ad;
            color: white;
            padding: 10px 16px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
        }

        .card a:hover {
            background: #123f7a;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            header {
                padding: 18px 5%;
            }

            .brand img {
                width: 38px;
                height: 38px;
            }

            .brand h2 {
                font-size: 15px;
            }

            main {
                padding: 25px 5%;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="brand">
            <img src="<?php echo e(asset('images/LOGO SMK.png')); ?>" alt="Logo Sekolah">
            <img src="<?php echo e(asset('images/logo.pplg.png')); ?>" alt="Logo PPLG">

            <div>
                <h2>SMKN 4 TASIKMALAYA</h2>
                <p>ADMINISTRATOR WEBSITE PPLG</p>
            </div>
        </div>

        <form class="logout" action="<?php echo e(route('admin.logout')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <button type="submit">Logout</button>
        </form>
    </header>

    <main>

        <section class="welcome">
            <h1>Selamat Datang, Admin!</h1>

            <p>
                Selamat datang di halaman Dashboard Admin website
                SMKN 4 TASIKMALAYA. Melalui halaman ini, kamu dapat
                mengelola data guru dan informasi About Saya.
            </p>
        </section>

        <section class="cards">

            <div class="card">
                <h3>Data Guru</h3>
                <p>
                    Kelola data guru PPLG, mulai dari menambahkan,
                    mengedit, melihat, hingga menghapus data guru.
                </p>
                <a href="<?php echo e(route('admin.guru.index')); ?>">
                    Kelola Data Guru
                </a>
            </div>

            <div class="card">
                <h3>About Saya</h3>
                <p>
                    Kelola informasi tentang identitas pembuat
                    website dan deskripsi website.
                </p>
                <a href="<?php echo e(route('admin.about.edit')); ?>">
                    Kelola About Saya
                </a>
            </div>

            <!-- KARTU KELOLA DASHBOARD BARU -->
            <div class="card">
                <h3>Dashboard Website</h3>
                <p>
                    Kelola dan ubah tulisan, judul, serta informasi
                    pada halaman Dashboard pengunjung website.
                </p>
                <a href="<?php echo e(route('admin.dashboard-content.edit')); ?>">
                    Edit Isi Dashboard
                </a>
            </div>

            <div class="card">
                <h3>Halaman Pengunjung</h3>
                <p>
                    Lihat tampilan website yang dapat diakses
                    oleh seluruh pengunjung tanpa login.
                </p>
                <a href="<?php echo e(route('dashboard')); ?>">
                    Lihat Website
                </a>
            </div>

        </section>

    </main>

    <footer>
        &copy; 2026 SMKN 4 TASIKMALAYA - Website Jurusan PPLG
    </footer>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-syaqilanurul-laravel13\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>