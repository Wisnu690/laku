<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Joblist extends Model
{
    use HasFactory;

    protected $table = 'joblists';

    protected $fillable = [
        'user_id',
        'image',
        'title',
        'company',
        'location',
        'type',
        'category',
        'description',
        'status',
        'salary',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}