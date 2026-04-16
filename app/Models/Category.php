<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Item;
use App\Models\Lending;
use App\Models\Repair;

class Category extends Model
{
    protected $fillable = [
        'nama_kategori',
        'pj_divisi'
    ];


    public function items()
    {
        return $this->hasMany(Item::class, 'kategori', 'id');       
    }

    public function lendings()
    {
        // Category punya banyak Lending, lewat perantara model Item
        return $this->hasManyThrough(Lending::class, Item::class);
    }

    public function repair()
    {
        // Sesuaikan nama class Repair dengan model di project-mu
        return $this->hasManyThrough(Repair::class, Item::class); 
    }
}
