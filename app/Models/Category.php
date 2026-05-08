<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory; // Đảm bảo dòng này có mặt trong class
    protected $fillable = ['category_name', 'description'];
    public function products() {
    return $this->hasMany(Product::class, 'category_id');
}
}
