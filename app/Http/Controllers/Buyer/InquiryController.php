<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\InquiryRequest;
use App\Models\Inquiry;
use App\Models\Product;
use App\Services\InquiryQuotationService;
use App\Traits\JsonResponds;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use RuntimeException;

class InquiryController extends Controller
{
    use JsonResponds;

    public function __construct(
        private readonly InquiryQuotationService $inquiryQuotationService
    ) {
    }

    public function index(Request $request): View
    {
        $query = Inquiry::where('buyer_id', $request->user()->id)
            ->with(['product.primaryImage', 'supplierCompany', 'quotations']);

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $inquiries = $query->latest()->paginate(12)->withQueryString();

        return view('buyer.inquiries.index', compact('inquiries'));
    }

    public function show(Inquiry $inquiry): View
    {
        Gate::authorize('view', $inquiry);
        $inquiry->load(['product.primaryImage', 'product.bulkPrices', 'supplierCompany', 'quotations.items']);

        return view('buyer.inquiries.show', compact('inquiry'));
    }

    public function store(InquiryRequest $request): JsonResponse|RedirectResponse
    {
        $product = Product::findOrFail($request->validated('product_id'));

        try {
            $inquiry = $this->inquiryQuotationService->createInquiry(
                $request->user(),
                $product,
                $request->validated()
            );

            if ($request->expectsJson()) {
                return $this->jsonSuccess(
                    "Inquiry {$inquiry->inquiry_number} sent to supplier successfully.",
                    ['inquiry' => $inquiry],
                    201
                );
            }

            return redirect()->route('buyer.inquiries.show', $inquiry)
                ->with('success', "Inquiry {$inquiry->inquiry_number} submitted successfully.");
        } catch (RuntimeException $e) {
            if ($request->expectsJson()) {
                return $this->jsonError($e->getMessage());
            }
            return back()->withErrors(['inquiry' => $e->getMessage()]);
        }
    }
}
