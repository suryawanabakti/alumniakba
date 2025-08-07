<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrestasiMahasiswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'judul',
        'file',
    ];

    /**
     * Get the user that owns the prestasi.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
