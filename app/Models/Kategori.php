<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'kd_kategori';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kd_kategori',
        'nama_kategori',
    ];

    public function bukus(): HasMany
    {
        return $this->hasMany(Buku::class, 'kd_kategori', 'kd_kategori');
    }
}