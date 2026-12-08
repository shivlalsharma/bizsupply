<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Category;
use App\Models\Company;
use App\Models\ContactMessage;
use App\Models\Product;
use App\Traits\JsonResponds;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    use JsonResponds;

    public function home(): View
    {
        $categories = Category::active()
            ->withCount(['products' => fn ($q) => $q->marketplaceVisible()])
            ->orderBy('sort_order')
            ->limit(8)
            ->get();

        $featuredProducts = Product::marketplaceVisible()
            ->with(['category', 'company', 'primaryImage', 'bulkPrices'])
            ->withAvg('approvedReviews', 'rating')
            ->where('is_featured', true)
            ->latest()
            ->limit(8)
            ->get();

        $popularProducts = Product::marketplaceVisible()
            ->with(['category', 'company', 'primaryImage', 'bulkPrices'])
            ->withAvg('approvedReviews', 'rating')
            ->orderByDesc('views_count')
            ->limit(8)
            ->get();

        $verifiedSuppliers = Company::approved()
            ->suppliers()
            ->withCount(['products' => fn ($q) => $q->marketplaceVisible()])
            ->orderByDesc('is_featured')
            ->limit(6)
            ->get();

        return view('public.home', compact(
            'categories',
            'featuredProducts',
            'popularProducts',
            'verifiedSuppliers'
        ));
    }

    public function about(): View
    {
        $stats = [
            'suppliers' => Company::approved()->suppliers()->count(),
            'products' => Product::marketplaceVisible()->count(),
            'categories' => Category::active()->count(),
        ];

        return view('public.about', compact('stats'));
    }

    public function contact(): View
    {
        return view('public.contact');
    }

    public function submitContact(ContactRequest $request): JsonResponse|RedirectResponse
    {
        $message = ContactMessage::create($request->validated());

        if ($request->expectsJson()) {
            return $this->jsonSuccess('Thank you for contacting BizSupply. Our B2B support team will respond within 24 hours.', [
                'id' => $message->id,
            ], 201);
        }

        return back()->with('success', 'Thank you! Your inquiry has been received by our B2B support team.');
    }

    public function categories(): View
    {
        $categories = Category::active()
            ->withCount(['products' => fn ($q) => $q->marketplaceVisible()])
            ->orderBy('sort_order')
            ->get();

        return view('public.categories', compact('categories'));
    }

    public function suppliers(Request $request): View
    {
        $query = Company::approved()
            ->suppliers()
            ->withCount(['products' => fn ($q) => $q->marketplaceVisible()]);

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('state', 'like', "%{$search}%")
                    ->orWhere('business_type', 'like', "%{$search}%");
            });
        }

        if ($type = $request->query('business_type')) {
            $query->where('business_type', $type);
        }

        $suppliers = $query->orderByDesc('is_featured')->paginate(12)->withQueryString();

        return view('public.suppliers.index', compact('suppliers'));
    }

    public function supplierProfile(Company $company): View
    {
        if (! $company->isApproved()) {
            abort(404);
        }

        $company->loadCount(['products' => fn ($q) => $q->marketplaceVisible()]);
        $products = Product::marketplaceVisible()
            ->where('company_id', $company->id)
            ->with(['category', 'primaryImage', 'bulkPrices'])
            ->withAvg('approvedReviews', 'rating')
            ->paginate(12);

        return view('public.suppliers.show', compact('company', 'products'));
    }
}
