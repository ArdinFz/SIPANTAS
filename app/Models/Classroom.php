<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kelas',
        'user_id',
    ];

    /**
     * Relasi ke Model User (Wali Kelas).
     */
    public function waliKelas()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke Model Student (1 Kelas punya banyak Siswa).
     */
    public function students()
    {
        return $this->hasMany(Student::class);
    }
}
