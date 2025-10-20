<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    //mengisi table yang tidak di izinkan
    use HasFactory;
    protected $fillable = [
        'image',
        'title',
        'description',
        'price',
        'stock',
    ];
}
