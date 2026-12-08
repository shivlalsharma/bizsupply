<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\NotificationService;
use App\Traits\JsonResponds;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    use JsonResponds;

    public function __construct(
        private readonly NotificationService $notificationService
    ) {
    }

    public function index(Request $request): View
    {
        $company = $request->user()->primaryCompany();
        $query = Product::where('company_id', $company?->id ?? 0)
            ->with(['category', 'primaryImage', 'bulkPrices']);

        if ($search = trim((string) $request->query('q'))) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('sku', 'like', "%{$search}%"));
        }

        if ($status = $request->query('status')) {
            $query->where('approval_status', $status);
        }

        $products = $query->latest()->paginate(12)->withQueryString();

        return view('supplier.products.index', compact('products', 'company'));
    }

    public function create(): View
    {
        Gate::authorize('create', Product::class);
        $categories = Category::active()->orderBy('name')->get();
        return view('supplier.products.create', compact('categories'));
    }

    public function store(ProductRequest $request): JsonResponse|RedirectResponse
    {
        Gate::authorize('create', Product::class);

        $company = $request->user()->primaryCompany();
        $data = $request->validated();

        $product = DB::transaction(function () use ($request, $company, $data) {
            $specifications = $this->extractSpecifications($request);

            $product = Product::create([
                'company_id' => $company->id,
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => Str::slug($data['name']) . '-' . strtolower(Str::random(5)),
                'sku' => strtoupper($data['sku']),
                'brand' => $data['brand'] ?? null,
                'short_description' => $data['short_description'] ?? null,
                'description' => $data['description'],
                'unit' => $data['unit'],
                'regular_price' => $data['regular_price'],
                'moq' => $data['moq'],
                'stock_quantity' => $data['stock_quantity'],
                'hsn_code' => $data['hsn_code'] ?? null,
                'gst_rate' => $data['gst_rate'],
                'lead_time_days' => $data['lead_time_days'],
                'specifications' => $specifications,
                'approval_status' => Product::STATUS_PENDING,
                'is_active' => $request->boolean('is_active', true),
            ]);

            $this->syncBulkSlabs($product, $data['slabs'] ?? []);
            $this->storeUploadedImages($product, $request->file('images', []));

            return $product;
        });

        $this->notificationService->notifyAdmins(
            'New Product Pending Approval',
            "{$company->name} added \"{$product->name}\" (SKU: {$product->sku}).",
            'approval',
            route('admin.products.index')
        );

        if ($request->expectsJson()) {
            return $this->jsonSuccess('Product added successfully and sent for admin approval.', [
                'product' => $product->load(['images', 'bulkPrices']),
                'redirect' => route('supplier.products.index'),
            ], 201);
        }

        return redirect()->route('supplier.products.index')
            ->with('success', 'Product created and submitted for admin approval.');
    }

    public function edit(Product $product): View
    {
        Gate::authorize('update', $product);
        $product->load(['images', 'bulkPrices']);
        $categories = Category::active()->orderBy('name')->get();

        return view('supplier.products.edit', compact('product', 'categories'));
    }

    public function update(ProductRequest $request, Product $product): JsonResponse|RedirectResponse
    {
        Gate::authorize('update', $product);
        $data = $request->validated();

        DB::transaction(function () use ($request, $product, $data) {
            $specifications = $this->extractSpecifications($request);

            $product->update([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'sku' => strtoupper($data['sku']),
                'brand' => $data['brand'] ?? null,
                'short_description' => $data['short_description'] ?? null,
                'description' => $data['description'],
                'unit' => $data['unit'],
                'regular_price' => $data['regular_price'],
                'moq' => $data['moq'],
                'stock_quantity' => $data['stock_quantity'],
                'hsn_code' => $data['hsn_code'] ?? null,
                'gst_rate' => $data['gst_rate'],
                'lead_time_days' => $data['lead_time_days'],
                'specifications' => $specifications,
                'is_active' => $request->boolean('is_active', true),
            ]);

            $this->syncBulkSlabs($product, $data['slabs'] ?? []);
            $this->storeUploadedImages($product, $request->file('images', []));
        });

        if ($request->expectsJson()) {
            return $this->jsonSuccess('Product updated successfully.', [
                'product' => $product->fresh(['images', 'bulkPrices']),
            ]);
        }

        return redirect()->route('supplier.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        Gate::authorize('delete', $product);

        $product->delete();

        if ($request->expectsJson()) {
            return $this->jsonSuccess('Product deleted successfully.');
        }

        return redirect()->route('supplier.products.index')->with('success', 'Product deleted successfully.');
    }

    public function uploadImages(Request $request, Product $product): JsonResponse
    {
        Gate::authorize('update', $product);

        $request->validate([
            'images' => ['required', 'array', 'max:6'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $created = $this->storeUploadedImages($product, $request->file('images', []));

        return $this->jsonSuccess('Images uploaded successfully.', [
            'images' => collect($created)->map(fn (ProductImage $img) => [
                'id' => $img->id,
                'url' => $img->url,
                'is_primary' => $img->is_primary,
            ]),
        ], 201);
    }

    public function deleteImage(Product $product, ProductImage $image): JsonResponse
    {
        Gate::authorize('update', $product);

        if ($image->product_id !== $product->id) {
            return $this->jsonError('Image does not belong to this product.', null, 403);
        }

        if (! str_starts_with($image->image_path, 'http') && ! str_starts_with($image->image_path, 'images/')) {
            Storage::disk('public')->delete($image->image_path);
        }

        $wasPrimary = $image->is_primary;
        $image->delete();

        if ($wasPrimary) {
            $next = $product->images()->first();
            if ($next) {
                $next->update(['is_primary' => true]);
            }
        }

        return $this->jsonSuccess('Image removed successfully.');
    }

    private function extractSpecifications(Request $request): array
    {
        $keys = $request->input('spec_keys', []);
        $values = $request->input('spec_values', []);
        $specs = [];

        foreach ($keys as $index => $key) {
            $k = trim((string) $key);
            $v = trim((string) ($values[$index] ?? ''));
            if ($k !== '' && $v !== '') {
                $specs[$k] = $v;
            }
        }

        return $specs;
    }

    private function syncBulkSlabs(Product $product, array $slabs): void
    {
        $product->bulkPrices()->delete();

        $validSlabs = collect($slabs)
            ->filter(fn ($slab) => ! empty($slab['min_qty']) && ! empty($slab['unit_price']))
            ->sortBy(fn ($slab) => (int) $slab['min_qty'])
            ->values();

        foreach ($validSlabs as $slab) {
            $product->bulkPrices()->create([
                'min_qty' => (int) $slab['min_qty'],
                'max_qty' => ! empty($slab['max_qty']) ? (int) $slab['max_qty'] : null,
                'unit_price' => round((float) $slab['unit_price'], 2),
            ]);
        }
    }

    private function storeUploadedImages(Product $product, array $files): array
    {
        $created = [];
        $hasPrimary = $product->images()->where('is_primary', true)->exists();
        $nextOrder = (int) ($product->images()->max('sort_order') ?? 0);

        foreach ($files as $file) {
            $path = $file->store('products', 'public');
            $nextOrder++;
            $created[] = $product->images()->create([
                'image_path' => $path,
                'alt_text' => $product->name,
                'is_primary' => ! $hasPrimary,
                'sort_order' => $nextOrder,
            ]);
            $hasPrimary = true;
        }

        return $created;
    }
}
