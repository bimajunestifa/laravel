<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';
    protected $primaryKey = 'nim'; // PK adalah nim
    public $incrementing = false;  // nim bukan auto increment
    protected $keyType = 'string'; // nim tipe string

    // ⬇️ isi kolom yang boleh mass assignment
    protected $fillable = [
        'nim',
        'nama',
        'jurusan',
    ];

    // ⬇️ matikan timestamps biar tidak nyari created_at & updated_at
    public $timestamps = false;
}
