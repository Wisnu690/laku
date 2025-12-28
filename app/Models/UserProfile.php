<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    use HasFactory;

    // Pastikan nama tabelnya sama persis dengan di phpMyAdmin
    protected $table = 'user_profiles';

    // Daftarkan kolom yang boleh diisi (sesuai gambar database kamu)
    protected $fillable = [
        'user_id',
        'avatar',
        'phone',
        'cv_path', // Ini penting, harus sama dengan di database!
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}