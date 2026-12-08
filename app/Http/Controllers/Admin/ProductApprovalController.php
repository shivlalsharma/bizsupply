<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\NotificationService;
use App\Traits\JsonResponds;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductApprovalController extends Controller
{
    use JsonResponds;

    public function __construct(
        private readonly NotificationService $notificationService
    ) {
    }

    public function index(Request $request): View
    {
        $query = Product::with(['company', 'category', 'primaryImage', 'bulkPrices']);

        if ($status = $request->query('status')) {
            $query->where('approval_status', $status);
        }

        if ($search = trim((string) $request->query('q'))) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('sku', 'like', "%{$search}%"));
        }

        $products = $query->latest()->paginate(15)->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    public function updateApproval(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected,pending'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $product->update([
            'approval_status' => $validated['status'],
            'approval_notes' => $validated['notes'] ?? null,
            'approved_at' => $validated['status'] === Product::STATUS_APPROVED ? now() : null,
            'approved_by' => $request->user()->id,
        ]);

        $product->loadMissing('company');
        if ($product->company) {
            $this->notificationService->notifyCompanyUsers(
                $product->company,
                'Product ' . ucfirst($validated['status']),
                "Your product \"{$product->name}\" has been {$validated['status']}.",
                'approval',
                route('supplier.products.index')
            );
        }

        if ($request->expectsJson()) {
            return $this->jsonSuccess("Product status updated to {$validated['status']}.", [
                'status' => $product->approval_status,
            ]);
        }

        return back()->with('success', "Product status updated to {$validated['status']}.");
    }

    public function toggleFeatured(Product $product): JsonResponse
    {
        $product->update(['is_featured' => ! $product->is_featured]);

        return $this->jsonSuccess('Product featured flag updated.', [
            'is_featured' => $product->is_featured,
        ]);
    }
}
