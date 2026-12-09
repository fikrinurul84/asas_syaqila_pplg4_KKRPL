
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru PPLG - SMKN 4 TASIKMALAYA</title>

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
    border-radius: 0;
    padding: 0;
}

        .identitas h2 {
            font-size: 18px;
        }

        .identitas p {
            font-size: 12px;
            margin-top: 5px;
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
        }

        .hero p {
            margin-top: 12px;
            color: #dbeafe;
        }

        .container {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .judul {
            margin-bottom: 22px;
        }

        .judul h2 {
            color: #123b70;
            font-size: 25px;
        }

        .judul p {
            color: #64748b;
            margin-top: 8px;
        }

        .tabel-card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            background: #123b70;
            color: white;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        tbody tr:hover {
            background: #eff6ff;
        }

        .kosong {
            text-align: center;
            padding: 35px;
            color: #64748b;
        }

        footer {
            background: #123b70;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 60px;
            font-size: 13px;
        }
    </style>
</head>

<body>

<header>
    <div class="identitas">
        <img src="<?php echo e(asset('images/LOGO SMK.png')); ?>" >
        <img src="<?php echo e(asset('images/logo.pplg.png')); ?>">

        <div>
            <h2>SMKN 4 TASIKMALAYA</h2>
            <p>Pengembangan Perangkat Lunak dan Gim</p>
        </div>
    </div>

    <nav>
        <a href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
        <a href="<?php echo e(route('guru.index')); ?>" class="aktif">Data Guru</a>
        <a href="<?php echo e(route('about')); ?>">About Saya</a>
    </nav>
</header>

<section class="hero">
    <h1>Data Guru PPLG</h1>
    <p>Mengenal tenaga pendidik jurusan Pengembangan Perangkat Lunak dan Gim</p>
</section>

<div class="container">
    <div class="judul">
        <h2>Daftar Guru PPLG</h2>
        <p>Informasi tenaga pendidik di jurusan PPLG SMKN 4 TASIKMALAYA.</p>
    </div>

    <div class="tabel-card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Guru</th>
                    <th>NIP</th>
                    <th>Mata Pelajaran</th>
                    <th>Email</th>
                    <th>Alamat</th>
                </tr>
            </thead>

            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($loop->iteration); ?></td>
                        <td><?php echo e($guru->nama_guru); ?></td>
                        <td><?php echo e($guru->nip ?? '-'); ?></td>
                        <td><?php echo e($guru->mata_pelajaran); ?></td>
                        <td><?php echo e($guru->email ?? '-'); ?></td>
                        <td><?php echo e($guru->alamat ?? '-'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="kosong">
                            Belum ada data guru PPLG yang ditambahkan.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<footer>
    &copy; <?php echo e(date('Y')); ?> SMKN 4 TASIKMALAYA | Jurusan PPLG
</footer>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-syaqilanurul-laravel13\resources\views/guru/index.blade.php ENDPATH**/ ?>