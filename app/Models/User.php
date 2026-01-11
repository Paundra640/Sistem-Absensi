<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'nis',
        'nama_siswa',
        'nama_lengkap',
        'kelas',
        'jenis_kelamin',
        'tahun_ajaran',
        'role',
        'password',
        'email',
        'email_verified_at',
        'remember_token',
        'whatsapp_phone',
        'otp_code',
        'otp_expires_at',
        'nama_guru',
        'face_descriptor',
        'barcode_data',
        'photo_path',
        'tanggal_lahir'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'face_descriptor' => 'array',
        'otp_expires_at' => 'datetime',
    ];

    /**
     * Get attendances for this user
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Check if user is admin
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is student
     */
    public function isStudent()
    {
        return $this->role === 'siswa';
    }

    /**
     * Get full student info
     */
    public function getFullStudentInfoAttribute()
    {
        return $this->nama_siswa . ' (' . $this->nis . ') - ' . $this->kelas;
    }
}
