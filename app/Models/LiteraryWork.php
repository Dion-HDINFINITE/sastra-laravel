<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LiteraryWork extends Model
{
    protected $fillable = ['judul', 'pengarang', 'tahun_terbit', 'kategori', 'ringkasan'];
}
