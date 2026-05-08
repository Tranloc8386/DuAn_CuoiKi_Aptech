<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Feedback extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'product_id', 'content', 'rating'];
    protected $table = 'feedbacks';
    public function user()
    {
        // Liên kết ngược lại bảng users qua khóa ngoại user_id
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Mối quan hệ: Một phản hồi thuộc về một sản phẩm.
     */
    public function product()
    {
        // Liên kết ngược lại bảng products qua khóa ngoại product_id
        return $this->belongsTo(Product::class, 'product_id');
    }
}
