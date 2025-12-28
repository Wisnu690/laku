<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    // Sesuaikan dengan kolom di migration kamu
    protected $fillable = [
        'user_id',
        'joblist_id', // <-- Sesuai migrasi
        'cv_resume',  // <-- Sesuai migrasi
        'message',
        'status'
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Joblist (Karena nama kolomnya joblist_id)
    public function job()
    {
        // Parameter kedua 'joblist_id' wajib ditulis karena nama method 'job' beda dengan 'joblist_id'
        return $this->belongsTo(Joblist::class, 'joblist_id'); 
    }
}