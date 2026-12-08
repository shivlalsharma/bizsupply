<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use App\Models\Quotation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class QuotationController extends Controller
{
    public function index(Request $request): View
    {
        $company = $request->user()->primaryCompany();
        $quotations = Quotation::where('supplier_company_id', $company?->id ?? 0)
            ->with(['inquiry.product', 'buyer', 'buyerCompany', 'items'])
            ->latest()
            ->paginate(12);

        return view('supplier.quotations.index', compact('quotations'));
    }

    public function show(Quotation $quotation): View
    {
        Gate::authorize('view', $quotation);
        $quotation->load(['inquiry.product', 'buyer', 'buyerCompany', 'items', 'order']);

        return view('supplier.quotations.show', compact('quotation'));
    }
}
