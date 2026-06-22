<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\ProductButton;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->latest()
            ->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('status', 1)->get();
        $allProducts = Product::all();

        return view('admin.products.create', compact('categories', 'allProducts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|max:255',
            'sku' => 'required|unique:products,sku',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        DB::beginTransaction();

        try {

            $product = Product::create([
                'category_id' => $request->category_id,
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'sku' => $request->sku,
                'short_description' => $request->short_description,
                'description' => $request->description,
                'price' => $request->price,
                'sale_price' => $request->sale_price,
                'stock' => $request->stock,
                'featured' => $request->featured ?? 0,
                'status' => $request->status ?? 1,
            ]);

            if ($request->button_name) {
                foreach ($request->button_name as $key => $name) {
                    if (!empty($name) && !empty($request->target_product_id[$key])) {
                        ProductButton::create([
                            'product_id' => $product->id,
                            'button_name' => $name,
                            'target_product_id' => $request->target_product_id[$key],
                        ]);
                    }
                }
            }

            if ($request->hasFile('images')) {

                foreach ($request->file('images') as $image) {

                    $fileName = time() . '_' . uniqid() . '.' . $image->extension();

                    $image->storeAs(
                        'products',
                        $fileName,
                        'public'
                    );

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image' => $fileName
                    ]);
                }
            }

            DB::commit();

            return redirect()
                ->route('products.index')
                ->with('success', 'Product Added Successfully');
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->withErrors($e->getMessage());
        }
    }

    public function edit(Product $product)
    {
        $categories = Category::all();

        $product->load('images', 'buttons');

        $allProducts = Product::where('id', '!=', $product->id)->get();

        return view(
            'admin.products.edit',
            compact('product', 'categories', 'allProducts')
        );
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|max:255',
            'sku' => 'required|unique:products,sku,' . $product->id,
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $product->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => \Str::slug($request->name),
            'sku' => $request->sku,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'stock' => $request->stock,
            'featured' => $request->featured ? 1 : 0,
            'status' => $request->status ? 1 : 0,
        ]);

        $product->buttons()->delete();

        if ($request->button_name) {
            foreach ($request->button_name as $key => $name) {
                if (!empty($name) && !empty($request->target_product_id[$key])) {
                    ProductButton::create([
                        'product_id' => $product->id,
                        'button_name' => $name,
                        'target_product_id' => $request->target_product_id[$key],
                    ]);
                }
            }
        }

        if ($request->hasFile('images')) {

            foreach ($request->file('images') as $image) {

                $fileName =
                    time() . '_' . uniqid() . '.' . $image->extension();

                $image->storeAs(
                    'products',
                    $fileName,
                    'public'
                );

                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $fileName
                ]);
            }
        }

        return redirect()
            ->route('products.index')
            ->with(
                'success',
                'Product Updated Successfully'
            );
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product Deleted Successfully');
    }

    public function deleteImage(ProductImage $image)
    {
        if ($image->image) {
            Storage::disk('public')->delete('products/' . $image->image);
        }

        $image->delete();

        return back()->with('success', 'Image Deleted Successfully');
    }

    public function show(Product $product)
    {
        $product->load([
            'category',
            'images'
        ]);

        return view(
            'admin.products.show',
            compact('product')
        );
    }

    public function trash()
    {
        $products = Product::onlyTrashed()
            ->latest()
            ->paginate(10);

        return view(
            'admin.products.trash',
            compact('products')
        );
    }

    public function restore($id)
    {
        Product::onlyTrashed()
            ->findOrFail($id)
            ->restore();

        return redirect()
            ->route('products.trash')
            ->with(
                'success',
                'Product Restored Successfully'
            );
    }

    public function forceDelete($id)
    {
        $product = Product::onlyTrashed()
            ->findOrFail($id);

        foreach ($product->images as $image) {
            \Storage::disk('public')
                ->delete(
                    'products/' . $image->image
                );

            $image->forceDelete();
        }

        $product->forceDelete();

        return redirect()
            ->route('products.trash')
            ->with(
                'success',
                'Product Permanently Deleted'
            );
    }
}
