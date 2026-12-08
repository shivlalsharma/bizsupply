<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\PricingService;
use App\Traits\JsonResponds;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CatalogController extends Controller
{
    use JsonResponds;

    public function __construct(
        private readonly PricingService $pricingService
    ) {
    }

    public function index(Request $request): View
    {
        $categories = Category::active()
            ->withCount(['products' => fn ($q) => $q->marketplaceVisible()])
            ->orderBy('sort_order')
            ->get();

        $products = $this->buildFilteredQuery($request)->paginate(12)->withQueryString();
        $wishlistProductIds = $this->getWishlistProductIds($request);

        return view('public.products.index', compact('categories', 'products', 'wishlistProductIds'));
    }

    public function filter(Request $request): JsonResponse
    {
        $products = $this->buildFilteredQuery($request)->paginate(12)->withQueryString();
        $wishlistProductIds = $this->getWishlistProductIds($request);

        $html = view('public.products._grid', compact('products', 'wishlistProductIds'))->render();

        return $this->jsonSuccess('Products loaded.', [
            'html' => $html,
            'total' => $products->total(),
            'current_page' => $products->currentPage(),
            'last_page' => $products->lastPage(),
        ]);
    }

    public function show(Request $request, Product $product): View
    {
        Gate::authorize('view', $product);

        $product->increment('views_count');
        $product->load([
            'category',
            'company',
            'images',
            'bulkPrices',
            'approvedReviews.user',
        ]);

        $relatedProducts = Product::marketplaceVisible()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['company', 'primaryImage', 'bulkPrices'])
            ->limit(4)
            ->get();

        $wishlistProductIds = $this->getWishlistProductIds($request);
        $initialPricing = $this->pricingService->calculateForProduct($product, $product->moq);

        return view('public.products.show', compact(
            'product',
            'relatedProducts',
            'wishlistProductIds',
            'initialPricing'
        ));
    }

    public function calculatePrice(Request $request, Product $product): JsonResponse
    {
        Gate::authorize('view', $product);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:10000000'],
        ]);

        $pricing = $this->pricingService->calculateForProduct($product, (int) $validated['quantity']);
        $pricing['meets_moq'] = (int) $validated['quantity'] >= $product->moq;
        $pricing['moq'] = $product->moq;
        $pricing['unit'] = $product->unit;

        return $this->jsonSuccess('Price calculated.', $pricing);
    }

    private function buildFilteredQuery(Request $request)
    {
        $query = Product::marketplaceVisible()
            ->with(['category', 'company', 'primaryImage', 'bulkPrices'])
            ->withAvg('approvedReviews', 'rating');

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhereHas('company', fn ($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($categorySlug = $request->query('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug)->orWhere('id', $categorySlug));
        }

        if ($minPrice = $request->query('min_price')) {
            $query->where('regular_price', '>=', (float) $minPrice);
        }

        if ($maxPrice = $request->query('max_price')) {
            $query->where('regular_price', '<=', (float) $maxPrice);
        }

        if ($maxMoq = $request->query('max_moq')) {
            $query->where('moq', '<=', (int) $maxMoq);
        }

        $sort = $request->query('sort', 'latest');
        match ($sort) {
            'price_asc' => $query->orderBy('regular_price', 'asc'),
            'price_desc' => $query->orderBy('regular_price', 'desc'),
            'popular' => $query->orderByDesc('views_count'),
            'moq_asc' => $query->orderBy('moq', 'asc'),
            default => $query->orderByDesc('is_featured')->latest(),
        };

        return $query;
    }

    private function getWishlistProductIds(Request $request): array
    {
        $user = $request->user();
        if (! $user || ! $user->wishlist) {
            return [];
        }
        return $user->wishlist->items()->pluck('product_id')->toArray();
    }
}
