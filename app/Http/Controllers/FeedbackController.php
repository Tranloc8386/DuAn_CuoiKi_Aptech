<?php

namespace App\Http\Controllers;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    public function store(Request $request) {
        $request->validate(['content' => 'required', 'rating' => 'integer|between:1,5']);

       Feedback::create([
            'user_id' => Auth::id(),
            'product_id' => $request->input('product_id'),
            'content' => $request->input('content'),
            'rating' => $request->input('rating'),
        ]); // Lưu phản hồi tiếng Việt có dấu

        return redirect()->back()->with('success', 'Cảm ơn bạn đã đánh giá!');
    }
}
