<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // BIAR AMAN DARI MASS ASSIGNMENT ERROR
    protected $fillable = [
        'image',
        'category_id',
        'name',
        'price',
        'stock',
        'description'
    ];

    // RELASI KE CATEGORY
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}