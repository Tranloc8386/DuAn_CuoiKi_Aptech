<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // 1. Hiển thị danh sách sản phẩm
    public function index()
    {
        $products = Product::with('category')->get();
        return view('products.index', compact('products'));
    }

    // 2. (MỚI) Hiển thị form tạo sản phẩm mới
    public function create()
    {
        $categories = Category::all(); // Lấy danh mục để chọn trong form
        return view('products.create', compact('categories'));
    }

    // 3. Lưu sản phẩm mới vào DB
    public function store(Request $request)
    {
        // Bạn nên validate dữ liệu trước khi lưu
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required'
        ]);

        Product::create($request->all());
        return redirect()->route('products.index')->with('success', 'Đã thêm mẫu váy mới!');
    }

    // 4. Xem chi tiết một sản phẩm
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('products.show', compact('product'));
    }

    // 5. (MỚI) Hiển thị form chỉnh sửa sản phẩm
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    // 6. (MỚI) Cập nhật dữ liệu sản phẩm vào DB
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
        ]);

        $product = Product::findOrFail($id);
        $product->update($request->all());

        return redirect()->route('products.index')->with('success', 'Cập nhật sản phẩm thành công!');
    }

    // 7. (MỚI) Xóa sản phẩm
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Đã xóa sản phẩm thành công!');
    }
}
