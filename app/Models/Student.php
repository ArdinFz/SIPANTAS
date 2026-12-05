<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'classroom_id',
        'nis',
        'nama_lengkap',
        'jenis_kelamin',
    ];

    // Relasi ke Model Classroom (Siswa milik 1 Kelas)
    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    // Relasi ke Model Attendance
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    // Relasi ke Model Score
    public function scores()
    {
        return $this->hasMany(Score::class);
    }

    // Relasi ke Model StudentReport (Catatan Wali Kelas)
    public function reports()
    {
        return $this->hasMany(StudentReport::class);
    }
}
