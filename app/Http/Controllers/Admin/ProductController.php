<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Http\Requests\Admin\Product\StoreProductRequest;
use App\Http\Requests\Admin\Product\UpdateProductRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }


public function store(StoreProductRequest $request)
{
    $data = $request->validated();

    // 1. Исправляем чекбокс (если есть в запросе — true, если нет — false)
    $data['is_active'] = $request->has('is_active');

    // 2. Обработка картинки
    if ($request->hasFile('image_url_file')) {
        $data['image_url'] = $request->file('image_url_file')->store('products', 'public');
    } elseif ($request->filled('image_url_text')) {
        $data['image_url'] = $request->input('image_url_text');
    }

    // 3. Если SKU пустой (хотя у тебя он в валидации required)
    if (empty($data['sku'])) {
        $data['sku'] = strtoupper(Str::random(10));
    }

    // 4. Удаляем поля, которые не нужны в БД
    unset($data['image_url_file'], $data['image_url_text']);

    // 5. САМОЕ ВАЖНОЕ: Пишем в базу
    $product = Product::create($data);

    return redirect()
        ->route('admin.products.index')
        ->with('success', 'Товар "' . $product->name . '" успешно создан!');
}

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product)
{
    $data = $request->validated();

    if ($request->hasFile('image_url_file')) {
        // Удаляем старую картинку, если это файл (а не URL)
        if ($product->image_url && !filter_var($product->image_url, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($product->image_url);
        }
        $data['image_url'] = $request->file('image_url_file')->store('products', 'public');
    } elseif ($request->filled('image_url_text')) {
        // Если вводят новый URL
        if ($product->image_url && !filter_var($product->image_url, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($product->image_url);
        }
        $data['image_url'] = $request->input('image_url_text');
    }

    $data['is_active'] = $request->has('is_active');

    // Удаляем поля, которые не нужны в БД
    unset($data['image_url_file'], $data['image_url_text']);

    $product->update($data);

    return redirect()
        ->route('admin.products.index')
        ->with('success', 'Товар "' . $product->name . '" успешно обновлён!');
}

    public function destroy(Product $product)
    {
        if ($product->image_url && !filter_var($product->image_url, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($product->image_url);
        }
        $product->delete();

        return back()->with('success', 'Товар "' . $product->name . '" успешно удалён!');
    }
}