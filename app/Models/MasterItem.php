<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterItem extends Model
{
    use HasFactory;

    protected $table = 'master_items'; // pastikan nama tabel benar

    protected $fillable = [
        'kode',
        'nama',
        'jenis',
        'harga_beli',
        'laba',
        'supplier',
        'foto'
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }
}
