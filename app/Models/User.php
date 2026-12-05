<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Kelas yang diampu sebagai Wali Kelas.
     */
    public function classroom()
    {
        return $this->hasOne(Classroom::class, 'user_id');
    }

    /**
     * Daftar kelas yang diampu (jika lebih dari satu).
     */
    public function classrooms()
    {
        return $this->hasMany(Classroom::class, 'user_id');
    }
}
