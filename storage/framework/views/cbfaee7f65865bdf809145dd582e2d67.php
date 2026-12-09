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
        <img src="<?php echo e(asset('images/LOGO SMK.png')); ?>" alt="Logo SMKN 4">
        <img src="<?php echo e(asset('images/logo.pplg.png')); ?>" alt="Logo PPLG">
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

    <?php if(session('success')): ?>
        <div class="pesan">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="pesan" style="background:#fee2e2;color:#991b1b;">
            Ada data yang belum benar. Silakan periksa kembali.
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('admin.dashboard-content.update')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="form-box">
            <h2>1. Bagian Pembuka</h2>

            <?php $__currentLoopData = ['hero_label' => 'Label Pembuka', 'hero_judul' => 'Judul Pembuka', 'hero_deskripsi' => 'Deskripsi Pembuka']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="field">
                    <label><?php echo e($label); ?></label>
                    <textarea name="konten[<?php echo e($key); ?>]"><?php echo e(old('konten.'.$key, $konten[$key] ?? '')); ?></textarea>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="form-box">
            <h2>2. Mengenal Jurusan PPLG</h2>

            <?php $__currentLoopData = ['intro_judul' => 'Judul Bagian', 'intro_subjudul' => 'Subjudul', 'intro_heading' => 'Judul Penjelasan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="field">
                    <label><?php echo e($label); ?></label>
                    <input type="text" name="konten[<?php echo e($key); ?>]" value="<?php echo e(old('konten.'.$key, $konten[$key] ?? '')); ?>">
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php $__currentLoopData = $konten['intro_paragraf']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $paragraf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="field">
                    <label>Paragraf <?php echo e($i + 1); ?></label>
                    <textarea name="konten[intro_paragraf][<?php echo e($i); ?>]"><?php echo e(old('konten.intro_paragraf.'.$i, $paragraf)); ?></textarea>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="form-box">
            <h2>3. Materi Pembelajaran</h2>

            <?php $__currentLoopData = ['materi_judul' => 'Judul Bagian', 'materi_subjudul' => 'Subjudul']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="field">
                    <label><?php echo e($label); ?></label>
                    <input type="text" name="konten[<?php echo e($key); ?>]" value="<?php echo e(old('konten.'.$key, $konten[$key] ?? '')); ?>">
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php $__currentLoopData = $konten['materi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="item-box">
                    <h3>Materi <?php echo e($i + 1); ?></h3>

                    <div class="field">
                        <label>Ikon</label>
                        <input type="text" name="konten[materi][<?php echo e($i); ?>][icon]" value="<?php echo e(old('konten.materi.'.$i.'.icon', $item['icon'])); ?>">
                    </div>

                    <div class="field">
                        <label>Nama Materi</label>
                        <input type="text" name="konten[materi][<?php echo e($i); ?>][judul]" value="<?php echo e(old('konten.materi.'.$i.'.judul', $item['judul'])); ?>">
                    </div>

                    <div class="field">
                        <label>Deskripsi Materi</label>
                        <textarea name="konten[materi][<?php echo e($i); ?>][deskripsi]"><?php echo e(old('konten.materi.'.$i.'.deskripsi', $item['deskripsi'])); ?></textarea>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="form-box">
            <h2>4. Tujuan Jurusan</h2>

            <?php $__currentLoopData = ['tujuan_judul' => 'Judul Bagian', 'tujuan_subjudul' => 'Subjudul', 'tujuan_heading' => 'Judul Daftar Tujuan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="field">
                    <label><?php echo e($label); ?></label>
                    <input type="text" name="konten[<?php echo e($key); ?>]" value="<?php echo e(old('konten.'.$key, $konten[$key] ?? '')); ?>">
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php $__currentLoopData = $konten['tujuan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="field">
                    <label>Tujuan <?php echo e($i + 1); ?></label>
                    <textarea name="konten[tujuan][<?php echo e($i); ?>]"><?php echo e(old('konten.tujuan.'.$i, $item)); ?></textarea>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="form-box">
            <h2>5. Kompetensi yang Dikembangkan</h2>

            <?php $__currentLoopData = ['kompetensi_judul' => 'Judul Bagian', 'kompetensi_subjudul' => 'Subjudul']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="field">
                    <label><?php echo e($label); ?></label>
                    <input type="text" name="konten[<?php echo e($key); ?>]" value="<?php echo e(old('konten.'.$key, $konten[$key] ?? '')); ?>">
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php $__currentLoopData = $konten['kompetensi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="item-box">
                    <h3>Kompetensi <?php echo e($i + 1); ?></h3>

                    <div class="field">
                        <label>Ikon</label>
                        <input type="text" name="konten[kompetensi][<?php echo e($i); ?>][icon]" value="<?php echo e(old('konten.kompetensi.'.$i.'.icon', $item['icon'])); ?>">
                    </div>

                    <div class="field">
                        <label>Nama Kompetensi</label>
                        <input type="text" name="konten[kompetensi][<?php echo e($i); ?>][judul]" value="<?php echo e(old('konten.kompetensi.'.$i.'.judul', $item['judul'])); ?>">
                    </div>

                    <div class="field">
                        <label>Deskripsi</label>
                        <textarea name="konten[kompetensi][<?php echo e($i); ?>][deskripsi]"><?php echo e(old('konten.kompetensi.'.$i.'.deskripsi', $item['deskripsi'])); ?></textarea>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="form-box">
            <h2>6. Prospek Lulusan PPLG</h2>

            <?php $__currentLoopData = ['karier_judul' => 'Judul Bagian', 'karier_subjudul' => 'Subjudul']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="field">
                    <label><?php echo e($label); ?></label>
                    <input type="text" name="konten[<?php echo e($key); ?>]" value="<?php echo e(old('konten.'.$key, $konten[$key] ?? '')); ?>">
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php $__currentLoopData = $konten['karier']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="item-box">
                    <h3>Karier <?php echo e($i + 1); ?></h3>

                    <div class="field">
                        <label>Nama Karier</label>
                        <input type="text" name="konten[karier][<?php echo e($i); ?>][judul]" value="<?php echo e(old('konten.karier.'.$i.'.judul', $item['judul'])); ?>">
                    </div>

                    <div class="field">
                        <label>Deskripsi</label>
                        <textarea name="konten[karier][<?php echo e($i); ?>][deskripsi]"><?php echo e(old('konten.karier.'.$i.'.deskripsi', $item['deskripsi'])); ?></textarea>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="form-box">
            <h2>7. Mengapa Memilih PPLG?</h2>

            <?php $__currentLoopData = ['alasan_judul' => 'Judul Bagian', 'alasan_subjudul' => 'Subjudul']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="field">
                    <label><?php echo e($label); ?></label>
                    <input type="text" name="konten[<?php echo e($key); ?>]" value="<?php echo e(old('konten.'.$key, $konten[$key] ?? '')); ?>">
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php $__currentLoopData = $konten['alasan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="field">
                    <label>Paragraf <?php echo e($i + 1); ?></label>
                    <textarea name="konten[alasan][<?php echo e($i); ?>]"><?php echo e(old('konten.alasan.'.$i, $item)); ?></textarea>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="form-box">
            <h2>8. Bagian Penutup</h2>

            <?php $__currentLoopData = ['penutup_judul' => 'Judul Penutup', 'penutup_deskripsi' => 'Deskripsi Penutup']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="field">
                    <label><?php echo e($label); ?></label>
                    <textarea name="konten[<?php echo e($key); ?>]"><?php echo e(old('konten.'.$key, $konten[$key] ?? '')); ?></textarea>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <button type="submit" class="tombol simpan">
            Simpan Perubahan
        </button>

        <a href="<?php echo e(route('admin.dashboard')); ?>" class="tombol kembali">
            Kembali
        </a>

    </form>

</div>

</body>
</html>
```<?php /**PATH C:\laragon\www\projek-syaqilanurul-laravel13\resources\views/admin/dashboard-content/edit.blade.php ENDPATH**/ ?>