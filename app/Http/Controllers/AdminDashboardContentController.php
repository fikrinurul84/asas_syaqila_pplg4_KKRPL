<?php

namespace App\Http\Controllers;

use App\Models\Dashboard;
use Illuminate\Http\Request;

class AdminDashboardContentController extends Controller
{
    private function isiAwal()
    {
        return [
            'hero_label' => 'PROFIL JURUSAN PPLG',
            'hero_judul' => 'Selamat Datang di Jurusan PPLG',
            'hero_deskripsi' => 'Mengenal lebih dekat jurusan Pengembangan Perangkat Lunak dan Gim SMKN 4 TASIKMALAYA. Tempat belajar, berkreasi, dan mengembangkan kemampuan di bidang teknologi digital.',

            'intro_judul' => 'Mengenal Jurusan PPLG',
            'intro_subjudul' => 'Pengembangan Perangkat Lunak dan Gim',
            'intro_heading' => 'Apa Itu PPLG?',
            'intro_paragraf' => [
                'PPLG merupakan singkatan dari Pengembangan Perangkat Lunak dan Gim. PPLG adalah salah satu bidang keahlian di Sekolah Menengah Kejuruan yang berfokus pada pembelajaran teknologi informasi, khususnya dalam pembuatan, pengembangan, pengujian, dan pemeliharaan perangkat lunak serta gim.',
                'Di jurusan ini, peserta didik diperkenalkan dengan berbagai ilmu dan keterampilan yang berhubungan dengan dunia teknologi. Pembelajaran tidak hanya berfokus pada teori, tetapi juga praktik secara langsung melalui berbagai proyek, latihan pemrograman, dan pembuatan aplikasi.',
                'Peserta didik dilatih untuk berpikir logis, kreatif, teliti, serta mampu menyelesaikan permasalahan menggunakan teknologi. Dengan begitu, siswa dapat memiliki bekal pengetahuan dan keterampilan untuk menghadapi perkembangan dunia digital.'
            ],

            'materi_judul' => 'Apa Saja yang Dipelajari di PPLG?',
            'materi_subjudul' => 'Berbagai pengetahuan dan keterampilan teknologi yang dipelajari.',
            'materi' => [
                [
                    'icon' => '💻',
                    'judul' => 'Dasar Pemrograman',
                    'deskripsi' => 'Mempelajari logika pemrograman, algoritma, variabel, percabangan, perulangan, dan cara membuat program.'
                ],
                [
                    'icon' => '🌐',
                    'judul' => 'Pemrograman Web',
                    'deskripsi' => 'Belajar membuat website menggunakan HTML, CSS, JavaScript, PHP, dan framework pengembangan web.'
                ],
                [
                    'icon' => '🗄️',
                    'judul' => 'Basis Data',
                    'deskripsi' => 'Mempelajari cara menyimpan, mengelola, mengolah, dan menghubungkan data menggunakan database seperti MySQL.'
                ],
                [
                    'icon' => '📱',
                    'judul' => 'Pengembangan Aplikasi',
                    'deskripsi' => 'Mengenal proses pembuatan aplikasi, mulai dari perencanaan, desain, pengkodean, hingga pengujian aplikasi.'
                ],
                [
                    'icon' => '🎮',
                    'judul' => 'Pembuatan Gim',
                    'deskripsi' => 'Mengenal proses pengembangan gim, logika permainan, desain karakter, dan mekanisme permainan.'
                ],
                [
                    'icon' => '🎨',
                    'judul' => 'UI/UX Design',
                    'deskripsi' => 'Belajar merancang tampilan dan pengalaman pengguna agar website atau aplikasi mudah digunakan dan menarik.'
                ],
            ],

            'tujuan_judul' => 'Tujuan Jurusan PPLG',
            'tujuan_subjudul' => 'Komitmen untuk membentuk generasi yang unggul di bidang teknologi.',
            'tujuan_heading' => 'Tujuan Pembelajaran PPLG',
            'tujuan' => [
                'Menghasilkan peserta didik yang memiliki pengetahuan dan keterampilan di bidang pengembangan perangkat lunak dan gim.',
                'Membentuk kemampuan berpikir logis, kritis, kreatif, dan sistematis dalam menyelesaikan permasalahan.',
                'Membekali siswa dengan kemampuan membuat, mengembangkan, dan menguji aplikasi perangkat lunak.',
                'Mendorong peserta didik untuk mampu mengikuti perkembangan teknologi informasi dan komunikasi.',
                'Menumbuhkan sikap disiplin, tanggung jawab, mandiri, dan mampu bekerja sama dalam sebuah tim.',
                'Mempersiapkan lulusan agar memiliki bekal untuk bekerja, berwirausaha, maupun melanjutkan pendidikan ke jenjang yang lebih tinggi.'
            ],

            'kompetensi_judul' => 'Kompetensi yang Dikembangkan',
            'kompetensi_subjudul' => 'Kemampuan yang dilatih selama belajar di jurusan PPLG.',
            'kompetensi' => [
                [
                    'icon' => '🧠',
                    'judul' => 'Berpikir Logis',
                    'deskripsi' => 'Mampu menganalisis masalah dan menemukan solusi melalui pemrograman.'
                ],
                [
                    'icon' => '💡',
                    'judul' => 'Kreativitas',
                    'deskripsi' => 'Mengembangkan ide menjadi aplikasi, website, dan produk digital yang bermanfaat.'
                ],
                [
                    'icon' => '🤝',
                    'judul' => 'Kerja Sama Tim',
                    'deskripsi' => 'Mampu bekerja sama dalam merancang dan mengerjakan proyek teknologi.'
                ],
                [
                    'icon' => '🎯',
                    'judul' => 'Pemecahan Masalah',
                    'deskripsi' => 'Terlatih menemukan kesalahan program dan memperbaikinya secara sistematis.'
                ],
            ],

            'karier_judul' => 'Prospek Lulusan PPLG',
            'karier_subjudul' => 'Berbagai peluang karier di bidang teknologi digital.',
            'karier' => [
                [
                    'judul' => 'Web Developer',
                    'deskripsi' => 'Membuat dan mengembangkan website sesuai kebutuhan pengguna.'
                ],
                [
                    'judul' => 'Programmer',
                    'deskripsi' => 'Menulis kode program untuk membuat dan mengembangkan perangkat lunak.'
                ],
                [
                    'judul' => 'Game Developer',
                    'deskripsi' => 'Mengembangkan gim mulai dari konsep hingga menjadi permainan yang dapat digunakan.'
                ],
                [
                    'judul' => 'Software Developer',
                    'deskripsi' => 'Merancang, membangun, dan memelihara berbagai aplikasi perangkat lunak.'
                ],
                [
                    'judul' => 'UI/UX Designer',
                    'deskripsi' => 'Merancang tampilan dan pengalaman pengguna pada aplikasi maupun website.'
                ],
                [
                    'judul' => 'Wirausaha Digital',
                    'deskripsi' => 'Membangun usaha sendiri melalui jasa pembuatan website, aplikasi, atau produk digital.'
                ],
            ],

            'alasan_judul' => 'Mengapa Memilih PPLG?',
            'alasan_subjudul' => 'Belajar teknologi sekaligus mengembangkan kreativitas.',
            'alasan' => [
                'Memilih jurusan PPLG merupakan salah satu pilihan bagi peserta didik yang memiliki ketertarikan terhadap komputer, teknologi, pemrograman, dan dunia digital. Jurusan ini memberikan kesempatan untuk mempelajari bagaimana sebuah website, aplikasi, dan gim dibuat dari awal hingga dapat digunakan.',
                'Selain mendapatkan pengetahuan teknis, siswa juga dilatih untuk berpikir kreatif, menyelesaikan masalah, bekerja dalam tim, serta memiliki rasa ingin tahu terhadap perkembangan teknologi.',
                'Melalui pembelajaran teori dan praktik, peserta didik diharapkan dapat menghasilkan karya digital yang bermanfaat dan memiliki kemampuan untuk terus belajar mengikuti perkembangan zaman.'
            ],

            'penutup_judul' => 'Jadilah Generasi Kreatif dan Melek Teknologi!',
            'penutup_deskripsi' => 'Terus belajar, berinovasi, dan kembangkan kemampuanmu. Masa depan teknologi dimulai dari ide dan karya yang kamu ciptakan hari ini.'
        ];
    }

    private function ambilDashboard()
    {
        return Dashboard::firstOrCreate(
            [],
            [
                'konten' => json_encode(
                    $this->isiAwal(),
                    JSON_UNESCAPED_UNICODE
                )
            ]
        );
    }

    public function show()
    {
        $dashboard = $this->ambilDashboard();
        $konten = json_decode($dashboard->konten, true);

        return view('welcome', compact('konten'));
    }

    public function edit()
    {
        $dashboard = $this->ambilDashboard();
        $konten = json_decode($dashboard->konten, true);

        return view('admin.dashboard-content.edit', compact('konten'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'konten' => 'required|array',
            'konten.*' => 'sometimes',
        ]);

        $dashboard = $this->ambilDashboard();

        $dashboard->update([
            'konten' => json_encode(
                $validated['konten'],
                JSON_UNESCAPED_UNICODE
            ),
        ]);

        return redirect()
            ->route('admin.dashboard-content.edit')
            ->with('success', 'Dashboard berhasil diperbarui!');
    }
}
