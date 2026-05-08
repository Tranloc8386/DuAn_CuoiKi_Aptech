<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory; // Dòng này quan trọng
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory; // Đảm bảo dòng này có mặt trong class
    protected $fillable = ['title', 'content', 'image_feature'];
}
