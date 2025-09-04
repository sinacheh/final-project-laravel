<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductsController extends Controller
{
    public function index()
    {
        $products = Products::all();
        return view('admin.products', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'price1' => 'required',
            'price2' => 'required',
            'price3' => 'required',
            'photo_addres' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // آپلود عکس
        $imagePath = $request->file('photo_addres')->store('products', 'public');

        $product = new Products();
        $product->title = $request->input('title');
        $product->description = $request->input('description');
        $product->price1 = $request->input('price1');
        $product->price2 = $request->input('price2');
        $product->price3 = $request->input('price3');
        $product->photo_addres = '/storage/' . $imagePath;
        $product->Property_link = $request->filled('Property_link')
            ? $request->input('Property_link')
            : 'https://bama.ir/';
        $product->save();

        return redirect()->route('products.index')->with('success', 'محصول با موفقیت افزوده شد.');
    }


    public function edit($id)
    {
        $product = Products::findOrFail($id);
        return view('admin.products.edit', compact('product'));


    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'price1' => 'required',
            'price2' => 'required',
            'price3' => 'required',
            'photo_addres' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $product = Products::findOrFail($id);

        $product->title = $request->input('title');
        $product->description = $request->input('description');
        $product->price1 = $request->input('price1');
        $product->price2 = $request->input('price2');
        $product->price3 = $request->input('price3');
        $product->Property_link = $request->filled('Property_link')
            ? $request->input('Property_link')
            : 'https://bama.ir/';




        if ($request->hasFile('photo_addres')) {
            $imagePath = $request->file('photo_addres')->store('products', 'public');
            $product->photo_addres = '/storage/' . $imagePath;
        }

        $product->save();

        return redirect()->route('products.index')->with('success', 'محصول با موفقیت ویرایش شد.');
    }

    public function destroy($id)
    {
        $product = Products::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'محصول با موفقیت حذف شد.');
    }
}
