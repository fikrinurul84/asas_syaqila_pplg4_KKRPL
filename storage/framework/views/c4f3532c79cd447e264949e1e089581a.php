<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Guru - Admin PPLG</title>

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
            background: linear-gradient(135deg, #123f7a, #1e5ca5);
            color: white;
            padding: 17px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
        }

       .brand img {
    width: 55px;
    height: 55px;
    object-fit: contain;
    background: transparent;
    padding: 0;
    border-radius: 0;
}

        .brand-text h2 {
            font-size: 19px;
            margin-bottom: 5px;
        }

        .brand-text p {
            font-size: 13px;
            color: #dbeafe;
        }

        header a {
            color: white;
            text-decoration: none;
            background: #2563a6;
            padding: 11px 17px;
            border-radius: 7px;
        }

        header a:hover {
            background: #347bc3;
        }

        main {
            padding: 35px 5%;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
            overflow-x: auto;
        }

        h1 {
            color: #123f7a;
            margin-bottom: 10px;
        }

        .description {
            color: #64748b;
            margin-bottom: 25px;
        }

        .add-button {
            display: inline-block;
            background: #16834a;
            color: white;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .add-button:hover {
            background: #116b3c;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            background: #123f7a;
            color: white;
            padding: 14px;
            text-align: left;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #e2e8f0;
        }

        tr:hover {
            background: #f8fafc;
        }

        .edit {
            background: #eab308;
            color: #222;
            padding: 7px 12px;
            border-radius: 5px;
            text-decoration: none;
        }

        .delete {
            background: #dc2626;
            color: white;
            padding: 7px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 25px;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }

        @media (max-width: 600px) {
            header {
                justify-content: center;
            }

            .brand-text h2 {
                font-size: 15px;
            }

            .brand img {
                width: 45px;
                height: 45px;
            }
        }
    </style>
</head>

<body>

<header>

    <div class="brand">

        <img src="<?php echo e(asset('images/LOGO SMK.png')); ?>"
             alt="Logo SMKN 4 TASIKMALAYA">

        <img src="<?php echo e(asset('images/logo.pplg.png')); ?>"
             alt="Logo PPLG">

        <div class="brand-text">
            <h2>SMKN 4 TASIKMALAYA</h2>
            <p>ADMINISTRATOR JURUSAN PPLG</p>
        </div>

    </div>

    <a href="<?php echo e(route('admin.dashboard')); ?>">
        Kembali ke Dashboard
    </a>

</header>

<main>

    <div class="container">

        <h1>Kelola Data Guru</h1>

        <p class="description">
            Kelola informasi guru yang mengajar di jurusan PPLG.
        </p>

        <?php if(session('success')): ?>
            <div class="success">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <a href="<?php echo e(route('admin.guru.create')); ?>" class="add-button">
            + Tambah Data Guru
        </a>

        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Guru</th>
                    <th>NIP</th>
                    <th>Mata Pelajaran</th>
                    <th>Email</th>
                    <th>Aksi</th>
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

                        <td>
                            <a href="<?php echo e(route('admin.guru.edit', $guru->id)); ?>"
                               class="edit">Edit</a>

                            <form action="<?php echo e(route('admin.guru.destroy', $guru->id)); ?>"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus data guru ini?')">

                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>

                                <button type="submit" class="delete">
                                    Hapus
                                </button>

                            </form>
                        </td>
                    </tr>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada data guru. Silakan tambahkan data guru.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</main>

<footer>
    &copy; 2026 SMKN 4 TASIKMALAYA - PPLG
</footer>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-syaqilanurul-laravel13\resources\views/admin/guru/index.blade.php ENDPATH**/ ?>