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

    <form action="<?php echo e(route('admin.guru.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <label for="nama_guru">Nama Lengkap Guru</label>
        <input
            type="text"
            id="nama_guru"
            name="nama_guru"
            value="<?php echo e(old('nama_guru')); ?>"
            placeholder="Masukkan nama lengkap guru"
            required
        >
        <?php $__errorArgs = ['nama_guru'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="error"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label for="nip">NIP</label>
        <input
            type="text"
            id="nip"
            name="nip"
            value="<?php echo e(old('nip')); ?>"
            placeholder="Masukkan NIP guru (opsional)"
        >
        <?php $__errorArgs = ['nip'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="error"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label for="mata_pelajaran">Mata Pelajaran</label>
        <input
            type="text"
            id="mata_pelajaran"
            name="mata_pelajaran"
            value="<?php echo e(old('mata_pelajaran')); ?>"
            placeholder="Contoh: Pemrograman Web"
            required
        >
        <?php $__errorArgs = ['mata_pelajaran'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="error"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label for="email">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            value="<?php echo e(old('email')); ?>"
            placeholder="Masukkan email guru (opsional)"
        >
        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="error"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label for="alamat">Alamat</label>
        <textarea
            id="alamat"
            name="alamat"
            placeholder="Masukkan alamat guru (opsional)"
        ><?php echo e(old('alamat')); ?></textarea>
        <?php $__errorArgs = ['alamat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="error"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <div class="buttons">
            <button type="submit">Simpan Data Guru</button>

            <a href="<?php echo e(route('admin.guru.index')); ?>" class="back">
                Kembali
            </a>
        </div>

    </form>

</div>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-syaqilanurul-laravel13\resources\views/admin/guru/create.blade.php ENDPATH**/ ?>