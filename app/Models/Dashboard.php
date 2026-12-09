<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dashboard extends Model
{
    protected $fillable = [
        'judul',
        'deskripsi',
        'judul_pembelajaran',
        'isi_pembelajaran',
        'judul_tujuan',
        'isi_tujuan',
        'judul_kompetensi',
        'isi_kompetensi',
        'judul_karier',
        'isi_karier',
        'judul_alasan',
        'isi_alasan',
        'konten',
    ];
}
