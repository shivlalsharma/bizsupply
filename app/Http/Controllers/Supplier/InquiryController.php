<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuotationRequest;
use App\Models\Inquiry;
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
        $company = $request->user()->primaryCompany();
        $query = Inquiry::where('supplier_company_id', $company?->id ?? 0)
            ->with(['product.primaryImage', 'buyer', 'buyerCompany', 'quotations']);

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $inquiries = $query->latest()->paginate(12)->withQueryString();

        return view('supplier.inquiries.index', compact('inquiries'));
    }

    public function show(Inquiry $inquiry): View
    {
        Gate::authorize('view', $inquiry);
        $inquiry->load(['product.bulkPrices', 'product.primaryImage', 'buyer', 'buyerCompany', 'quotations.items']);

        return view('supplier.inquiries.show', compact('inquiry'));
    }

    public function submitQuotation(QuotationRequest $request, Inquiry $inquiry): JsonResponse|RedirectResponse
    {
        Gate::authorize('quote', $inquiry);

        try {
            $quotation = $this->inquiryQuotationService->submitQuotation(
                $request->user(),
                $inquiry,
                $request->validated()
            );

            if ($request->expectsJson()) {
                return $this->jsonSuccess('Quotation sent to buyer successfully.', [
                    'quotation' => $quotation->load('items'),
                    'redirect' => route('supplier.inquiries.show', $inquiry),
                ], 201);
            }

            return redirect()->route('supplier.inquiries.show', $inquiry)
                ->with('success', "Quotation {$quotation->quotation_number} sent to buyer.");
        } catch (RuntimeException $e) {
            if ($request->expectsJson()) {
                return $this->jsonError($e->getMessage());
            }
            return back()->withErrors(['quotation' => $e->getMessage()]);
        }
    }
}
