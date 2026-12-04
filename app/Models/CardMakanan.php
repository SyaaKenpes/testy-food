<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CardMakanan extends Model
{
    use HasFactory;

    protected $table = 'card_makanans';

    protected $fillable = [
        'img',
        'judul',
        'deskripsi',
        'is_actived',
        'urutan'
    ];
}