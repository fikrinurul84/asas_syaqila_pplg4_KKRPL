<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'gurus';

    protected $primaryKey = 'id_guru';

    public $timestamps = false;

    protected $fillable = [
        'nip',
        'nama_guru',
        'id_mapel',
        'no_telepon',
        'alamat'
    ];

    public function mapel()
    {
        return $this->belongsTo(
            Mapel::class,
            'id_mapel',
            'id_mapel'
        );
    }
}