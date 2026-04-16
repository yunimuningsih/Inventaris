<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'kategori',
        'nama',
        'total',
        'repair',
        'lending',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'kategori', 'id');
    }

    public function lendings()
    {
        return $this->hasMany(Lending::class, 'Item_id', 'id');
    }
}
