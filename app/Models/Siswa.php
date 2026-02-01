<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'id_siswa';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'NISN',
        'password',
        'Nama',
        'Kelas',
        'Jurusan',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Relasi ke aspirasi
     */
    public function aspirasi()
    {
        return $this->hasMany(Aspirasi::class, 'id_siswa', 'id_siswa');
    }
}
