<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Quotation;
use App\Services\InquiryQuotationService;
use App\Traits\JsonResponds;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use RuntimeException;

class QuotationController extends Controller
{
    use JsonResponds;

    public function __construct(
        private readonly InquiryQuotationService $inquiryQuotationService
    ) {
    }

    public function index(Request $request): View
    {
        $quotations = Quotation::where('buyer_id', $request->user()->id)
            ->with(['inquiry.product', 'supplierCompany', 'items', 'order'])
            ->latest()
            ->paginate(12);

        return view('buyer.quotations.index', compact('quotations'));
    }

    public function compare(Request $request): View
    {
        $ids = collect(explode(',', (string) $request->query('ids', '')))
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->take(4);

        $query = Quotation::where('buyer_id', $request->user()->id)
            ->with(['inquiry.product', 'supplierCompany', 'items']);

        if ($ids->isNotEmpty()) {
            $query->whereIn('id', $ids);
        } else {
            $query->latest()->limit(4);
        }

        $quotations = $query->get();

        return view('buyer.quotations.compare', compact('quotations'));
    }

    public function show(Request $request, Quotation $quotation): View
    {
        Gate::authorize('view', $quotation);
        $quotation->load(['inquiry.product.primaryImage', 'supplierCompany', 'items', 'order']);

        $user = $request->user();
        $companyIds = $user->companies()->pluck('companies.id');
        $addresses = Address::where('user_id', $user->id)
            ->orWhereIn('company_id', $companyIds)
            ->orderByDesc('is_default')
            ->get();

        return view('buyer.quotations.show', compact('quotation', 'addresses'));
    }

    public function respond(Request $request, Quotation $quotation): JsonResponse|RedirectResponse
    {
        Gate::authorize('respond', $quotation);

        $validated = $request->validate([
            'decision' => ['required', 'in:accept,reject'],
        ]);

        try {
            $updated = $this->inquiryQuotationService->respondToQuotation(
                $request->user(),
                $quotation,
                $validated['decision']
            );

            $msg = $validated['decision'] === 'accept'
                ? 'Quotation accepted. You can now convert it into an order.'
                : 'Quotation rejected.';

            if ($request->expectsJson()) {
                return $this->jsonSuccess($msg, ['status' => $updated->status]);
            }

            return back()->with('success', $msg);
        } catch (RuntimeException $e) {
            if ($request->expectsJson()) {
                return $this->jsonError($e->getMessage());
            }
            return back()->withErrors(['quotation' => $e->getMessage()]);
        }
    }

    public function convertToOrder(Request $request, Quotation $quotation): JsonResponse|RedirectResponse
    {
        Gate::authorize('respond', $quotation);

        $validated = $request->validate([
            'shipping_address_id' => ['nullable', 'integer', 'exists:addresses,id'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        try {
            $order = $this->inquiryQuotationService->convertQuotationToOrder(
                $request->user(),
                $quotation,
                $validated['shipping_address_id'] ?? null,
                $validated['notes'] ?? null
            );

            if ($request->expectsJson()) {
                return $this->jsonSuccess("Order {$order->order_number} created from quotation.", [
                    'order' => $order,
                    'redirect' => route('buyer.orders.show', $order),
                ], 201);
            }

            return redirect()->route('buyer.orders.show', $order)
                ->with('success', "Quotation converted into Order {$order->order_number}.");
        } catch (RuntimeException $e) {
            if ($request->expectsJson()) {
                return $this->jsonError($e->getMessage());
            }
            return back()->withErrors(['convert' => $e->getMessage()]);
        }
    }
}
