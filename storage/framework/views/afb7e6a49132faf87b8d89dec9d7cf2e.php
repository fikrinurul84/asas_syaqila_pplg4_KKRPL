<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SMKN 4 TASIKMALAYA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
            scroll-behavior: smooth;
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
            border-radius: 0;
            padding: 0;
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
            align-items: center;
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

        /* TOMBOL LOGIN ADMIN */
        nav a.btn-login {
            background: #ffffff;
            color: #123b70;
            padding: 11px 20px;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }

        nav a.btn-login:hover {
            background: #8de4ff;
            color: #123b70;
            transform: translateY(-2px);
        }

        .hero {
            background: linear-gradient(120deg, #123b70, #2678bd);
            color: white;
            padding: 85px 8%;
            text-align: center;
        }

        .hero h1 {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .hero p {
            max-width: 750px;
            margin: auto;
            color: #e0f2fe;
            font-size: 17px;
        }

        .hero-label {
            display: inline-block;
            background: rgba(255,255,255,0.15);
            padding: 7px 18px;
            border-radius: 30px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .container {
            max-width: 1150px;
            margin: auto;
            padding: 65px 22px;
        }

        .section-title {
            text-align: center;
            margin-bottom: 35px;
        }

        .section-title h2 {
            color: #123b70;
            font-size: 29px;
            margin-bottom: 8px;
        }

        .section-title p {
            color: #64748b;
        }

        .tentang {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .tentang h3 {
            color: #123b70;
            margin-bottom: 12px;
            font-size: 22px;
        }

        .tentang p {
            color: #475569;
            text-align: justify;
            margin-bottom: 13px;
        }

        .materi-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .materi-card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 5px 18px rgba(0,0,0,0.05);
            border-bottom: 4px solid #2678bd;
            transition: 0.3s;
        }

        .materi-card:hover {
            transform: translateY(-5px);
        }

        .materi-card .icon {
            font-size: 35px;
            margin-bottom: 12px;
        }

        .materi-card h3 {
            color: #123b70;
            margin-bottom: 9px;
            font-size: 18px;
        }

        .materi-card p {
            color: #64748b;
            font-size: 14px;
        }

        .tujuan {
            background: #e1efff;
        }

        .tujuan-box {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 15px;
        }

        .tujuan-box h3 {
            color: #123b70;
            margin-bottom: 15px;
        }

        .tujuan-box ul {
            padding-left: 23px;
            color: #475569;
        }

        .tujuan-box li {
            margin-bottom: 10px;
        }

        .kompetensi-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .kompetensi-item {
            background: white;
            padding: 22px;
            border-radius: 12px;
            display: flex;
            align-items: flex-start;
            gap: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }

        .kompetensi-item span {
            font-size: 28px;
        }

        .kompetensi-item h3 {
            color: #123b70;
            font-size: 17px;
        }

        .kompetensi-item p {
            color: #64748b;
            font-size: 14px;
        }

        .karier {
            background: #123b70;
            color: white;
        }

        .karier .section-title h2 {
            color: white;
        }

        .karier .section-title p {
            color: #dbeafe;
        }

        .karier-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .karier-card {
            background: rgba(255,255,255,0.10);
            padding: 25px;
            border-radius: 13px;
            border: 1px solid rgba(255,255,255,0.15);
        }

        .karier-card h3 {
            margin-bottom: 8px;
            color: #8de4ff;
        }

        .karier-card p {
            font-size: 14px;
            color: #e0f2fe;
        }

        .alasan {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 18px rgba(0,0,0,0.05);
        }

        .alasan p {
            color: #475569;
            text-align: justify;
            margin-bottom: 13px;
        }

        .penutup {
            text-align: center;
            background: linear-gradient(120deg, #2678bd, #123b70);
            color: white;
            padding: 55px 20px;
        }

        .penutup h2 {
            font-size: 27px;
            margin-bottom: 12px;
        }

        .penutup p {
            max-width: 700px;
            margin: auto;
            color: #dbeafe;
        }

        footer {
            background: #0c294d;
            color: white;
            text-align: center;
            padding: 22px;
            font-size: 13px;
        }

        @media (max-width: 800px) {
            header {
                justify-content: center;
            }

            nav {
                justify-content: center;
            }

            .materi-grid, .karier-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .hero h1 {
                font-size: 30px;
            }
        }

        @media (max-width: 550px) {
            .materi-grid, .karier-grid, .kompetensi-grid {
                grid-template-columns: 1fr;
            }

            .identitas h2 {
                font-size: 14px;
            }

            .hero {
                padding: 60px 20px;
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
        <a href="<?php echo e(route('dashboard')); ?>" class="aktif">Dashboard</a>
        <a href="<?php echo e(route('guru.index')); ?>">Data Guru</a>
        <a href="<?php echo e(route('about')); ?>">About Saya</a>

        <!-- LOGIN KHUSUS ADMIN -->
        <a href="<?php echo e(route('admin.login')); ?>" class="btn-login">
            🔒 Login Admin
        </a>
    </nav>
</header>

<section class="hero">
    <span class="hero-label">PROFIL JURUSAN PPLG</span>
    <h1>Selamat Datang di Jurusan PPLG</h1>
    <p>
        Mengenal lebih dekat jurusan Pengembangan Perangkat Lunak dan Gim
        SMKN 4 TASIKMALAYA. Tempat belajar, berkreasi, dan mengembangkan
        kemampuan di bidang teknologi digital.
    </p>
</section>

<section class="container">
    <div class="section-title">
        <h2>Mengenal Jurusan PPLG</h2>
        <p>Pengembangan Perangkat Lunak dan Gim</p>
    </div>

    <div class="tentang">
        <h3>Apa Itu PPLG?</h3>

        <p>
            PPLG merupakan singkatan dari Pengembangan Perangkat Lunak dan Gim.
            PPLG adalah salah satu bidang keahlian di Sekolah Menengah Kejuruan
            yang berfokus pada pembelajaran teknologi informasi, khususnya
            dalam pembuatan, pengembangan, pengujian, dan pemeliharaan perangkat
            lunak serta gim.
        </p>

        <p>
            Di jurusan ini, peserta didik diperkenalkan dengan berbagai ilmu
            dan keterampilan yang berhubungan dengan dunia teknologi.
            Pembelajaran tidak hanya berfokus pada teori, tetapi juga
            praktik secara langsung melalui berbagai proyek, latihan
            pemrograman, dan pembuatan aplikasi.
        </p>

        <p>
            Peserta didik dilatih untuk berpikir logis, kreatif, teliti,
            serta mampu menyelesaikan permasalahan menggunakan teknologi.
            Dengan begitu, siswa dapat memiliki bekal pengetahuan dan
            keterampilan untuk menghadapi perkembangan dunia digital.
        </p>
    </div>
</section>

<section class="container" style="padding-top: 15px;">
    <div class="section-title">
        <h2>Apa Saja yang Dipelajari di PPLG?</h2>
        <p>Berbagai pengetahuan dan keterampilan teknologi yang dipelajari.</p>
    </div>

    <div class="materi-grid">
        <div class="materi-card">
            <div class="icon">💻</div>
            <h3>Dasar Pemrograman</h3>
            <p>
                Mempelajari logika pemrograman, algoritma, variabel,
                percabangan, perulangan, dan cara membuat program.
            </p>
        </div>

        <div class="materi-card">
            <div class="icon">🌐</div>
            <h3>Pemrograman Web</h3>
            <p>
                Belajar membuat website menggunakan HTML, CSS,
                JavaScript, PHP, dan framework pengembangan web.
            </p>
        </div>

        <div class="materi-card">
            <div class="icon">🗄️</div>
            <h3>Basis Data</h3>
            <p>
                Mempelajari cara menyimpan, mengelola, mengolah,
                dan menghubungkan data menggunakan database seperti MySQL.
            </p>
        </div>

        <div class="materi-card">
            <div class="icon">📱</div>
            <h3>Pengembangan Aplikasi</h3>
            <p>
                Mengenal proses pembuatan aplikasi, mulai dari perencanaan,
                desain, pengkodean, hingga pengujian aplikasi.
            </p>
        </div>

        <div class="materi-card">
            <div class="icon">🎮</div>
            <h3>Pembuatan Gim</h3>
            <p>
                Mengenal proses pengembangan gim, logika permainan,
                desain karakter, dan mekanisme permainan.
            </p>
        </div>

        <div class="materi-card">
            <div class="icon">🎨</div>
            <h3>UI/UX Design</h3>
            <p>
                Belajar merancang tampilan dan pengalaman pengguna
                agar website atau aplikasi mudah digunakan dan menarik.
            </p>
        </div>
    </div>
</section>

<section class="tujuan">
    <div class="container">
        <div class="section-title">
            <h2>Tujuan Jurusan PPLG</h2>
            <p>Komitmen untuk membentuk generasi yang unggul di bidang teknologi.</p>
        </div>

        <div class="tujuan-box">
            <h3>Tujuan Pembelajaran PPLG</h3>

            <ul>
                <li>Menghasilkan peserta didik yang memiliki pengetahuan dan keterampilan di bidang pengembangan perangkat lunak dan gim.</li>
                <li>Membentuk kemampuan berpikir logis, kritis, kreatif, dan sistematis dalam menyelesaikan permasalahan.</li>
                <li>Membekali siswa dengan kemampuan membuat, mengembangkan, dan menguji aplikasi perangkat lunak.</li>
                <li>Mendorong peserta didik untuk mampu mengikuti perkembangan teknologi informasi dan komunikasi.</li>
                <li>Menumbuhkan sikap disiplin, tanggung jawab, mandiri, dan mampu bekerja sama dalam sebuah tim.</li>
                <li>Mempersiapkan lulusan agar memiliki bekal untuk bekerja, berwirausaha, maupun melanjutkan pendidikan ke jenjang yang lebih tinggi.</li>
            </ul>
        </div>
    </div>
</section>

<section class="container">
    <div class="section-title">
        <h2>Kompetensi yang Dikembangkan</h2>
        <p>Kemampuan yang dilatih selama belajar di jurusan PPLG.</p>
    </div>

    <div class="kompetensi-grid">
        <div class="kompetensi-item">
            <span>🧠</span>
            <div>
                <h3>Berpikir Logis</h3>
                <p>Mampu menganalisis masalah dan menemukan solusi melalui pemrograman.</p>
            </div>
        </div>

        <div class="kompetensi-item">
            <span>💡</span>
            <div>
                <h3>Kreativitas</h3>
                <p>Mengembangkan ide menjadi aplikasi, website, dan produk digital yang bermanfaat.</p>
            </div>
        </div>

        <div class="kompetensi-item">
            <span>🤝</span>
            <div>
                <h3>Kerja Sama Tim</h3>
                <p>Mampu bekerja sama dalam merancang dan mengerjakan proyek teknologi.</p>
            </div>
        </div>

        <div class="kompetensi-item">
            <span>🎯</span>
            <div>
                <h3>Pemecahan Masalah</h3>
                <p>Terlatih menemukan kesalahan program dan memperbaikinya secara sistematis.</p>
            </div>
        </div>
    </div>
</section>

<section class="karier">
    <div class="container">
        <div class="section-title">
            <h2>Prospek Lulusan PPLG</h2>
            <p>Berbagai peluang karier di bidang teknologi digital.</p>
        </div>

        <div class="karier-grid">
            <div class="karier-card">
                <h3>Web Developer</h3>
                <p>Membuat dan mengembangkan website sesuai kebutuhan pengguna.</p>
            </div>

            <div class="karier-card">
                <h3>Programmer</h3>
                <p>Menulis kode program untuk membuat dan mengembangkan perangkat lunak.</p>
            </div>

            <div class="karier-card">
                <h3>Game Developer</h3>
                <p>Mengembangkan gim mulai dari konsep hingga menjadi permainan yang dapat digunakan.</p>
            </div>

            <div class="karier-card">
                <h3>Software Developer</h3>
                <p>Merancang, membangun, dan memelihara berbagai aplikasi perangkat lunak.</p>
            </div>

            <div class="karier-card">
                <h3>UI/UX Designer</h3>
                <p>Merancang tampilan dan pengalaman pengguna pada aplikasi maupun website.</p>
            </div>

            <div class="karier-card">
                <h3>Wirausaha Digital</h3>
                <p>Membangun usaha sendiri melalui jasa pembuatan website, aplikasi, atau produk digital.</p>
            </div>
        </div>
    </div>
</section>

<section class="container">
    <div class="section-title">
        <h2>Mengapa Memilih PPLG?</h2>
        <p>Belajar teknologi sekaligus mengembangkan kreativitas.</p>
    </div>

    <div class="alasan">
        <p>
            Memilih jurusan PPLG merupakan salah satu pilihan bagi peserta
            didik yang memiliki ketertarikan terhadap komputer, teknologi,
            pemrograman, dan dunia digital. Jurusan ini memberikan kesempatan
            untuk mempelajari bagaimana sebuah website, aplikasi, dan gim
            dibuat dari awal hingga dapat digunakan.
        </p>

        <p>
            Selain mendapatkan pengetahuan teknis, siswa juga dilatih
            untuk berpikir kreatif, menyelesaikan masalah, bekerja dalam tim,
            serta memiliki rasa ingin tahu terhadap perkembangan teknologi.
        </p>

        <p>
            Melalui pembelajaran teori dan praktik, peserta didik diharapkan
            dapat menghasilkan karya digital yang bermanfaat dan memiliki
            kemampuan untuk terus belajar mengikuti perkembangan zaman.
        </p>
    </div>
</section>

<section class="penutup">
    <h2>Jadilah Generasi Kreatif dan Melek Teknologi!</h2>
    <p>
        Terus belajar, berinovasi, dan kembangkan kemampuanmu.
        Masa depan teknologi dimulai dari ide dan karya yang kamu ciptakan hari ini.
    </p>
</section>

<footer>
    &copy; <?php echo e(date('Y')); ?> SMKN 4 TASIKMALAYA | Jurusan PPLG
</footer>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-syaqilanurul-laravel13\resources\views/welcome.blade.php ENDPATH**/ ?>