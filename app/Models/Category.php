<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
 protected $fillable = ['kode','nama'];

    // RELASI KE MASTER ITEM
    public function masterItems()
    {
        return $this->belongsToMany(MasterItem::class);
    }

}
