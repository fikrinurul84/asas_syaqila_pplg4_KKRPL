<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    protected $fillable = [
        'nama',
        'kelas',
        'jurusan',
        'sekolah',
        'alamat',
        'tentang_saya',
        'tentang_website',
    ];
}
