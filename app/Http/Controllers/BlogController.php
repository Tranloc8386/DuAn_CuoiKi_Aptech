<?php

namespace App\Http\Controllers;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index() {
        $blogs = Blog::latest()->get(); // Lấy bài viết mới nhất
        return view('client.blogs.index', compact('blogs'));
    }

    public function store(Request $request) {
        Blog::create($request->all()); // Lưu title, content, image_feature
        return redirect()->back();
    }
}
