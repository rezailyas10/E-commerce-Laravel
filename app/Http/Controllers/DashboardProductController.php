<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductGallery;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Admin\ProductRequest;

class DashboardProductController extends Controller
{
     /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $products = Product::with(['galleries', 'category'])
        ->where('users_id',Auth::user()->id)
        ->get();
        return view('pages.dashboard-products', [
            'products' => $products
        ]);
    }
    public function detail(Request $request, $id)
    {
        $product = Product::with(['galleries', 'category', 'user'])->findOrFail($id);
        $categories = Category::all();
        return view('pages.dashboard-products-details', [
            'product' => $product,
            'categories' => $categories
        ]);
    }
    public function create()
    {
        $categories = Category::all();
        return view('pages.dashboard-products-create', [
            'categories' => $categories
        ]);
    }

    public function store(ProductRequest $request)
{
    // Validate the request to ensure 'photos' field is present and is a file
    $request->validate([
        'photos' => 'required|file|mimes:jpg,png,jpeg|max:2048'
    ]);

    $data = $request->all();
    $data['slug'] = Str::slug($request->name);

    // Create the product first
    $product = Product::create($data);

    // Check if file is uploaded
    if ($request->hasFile('photos')) {
        // Store the file and get the path
        $filePath = $request->file('photos')->store('assets/product', 'public');

        // Create the gallery entry
        $gallery = [
            'products_id' => $product->id,
            'photos' => $filePath
        ];

        ProductGallery::create($gallery);
    }

    return redirect()->route('dashboard-product');
}



    public function uploadGallery(Request $request) {
        $data = $request->all();
        $data['photos'] = $request->file('photos')->store('assets/product','public');

        ProductGallery::create($data);

        return redirect()->route('dashboard-product-details', $request->products_id);

    }
    public function deleteGallery(Request $request, $id) {
        $item = ProductGallery::findOrFail($id);
        $item->delete();

        return redirect()->route('dashboard-product-details', $item->products_id);

    }
    public function delete(Request $request, $id) {
        $item = Product::findOrFail($id);
        $item->delete();

        return redirect()->route('dashboard-product');

    }

    public function update(ProductRequest $request, $id)
    {
        $data = $request->all();

       
        $item = Product::findOrFail($id);

        $item->update($data);
        $data['slug'] = Str::slug($request->name);
        return redirect()->route('dashboard-product');

    }

}
