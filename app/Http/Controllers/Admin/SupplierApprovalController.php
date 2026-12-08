<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use App\Services\NotificationService;
use App\Traits\JsonResponds;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SupplierApprovalController extends Controller
{
    use JsonResponds;

    public function __construct(
        private readonly NotificationService $notificationService
    ) {
    }

    public function index(Request $request): View
    {
        $query = Company::whereHas('users', fn ($q) => $q->where('role', User::ROLE_SUPPLIER))
            ->with(['users', 'verifier'])
            ->withCount('products');

        if ($status = $request->query('status')) {
            $query->where('verification_status', $status);
        }

        if ($search = trim((string) $request->query('q'))) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('gst_number', 'like', "%{$search}%"));
        }

        $suppliers = $query->latest()->paginate(15)->withQueryString();

        return view('admin.suppliers.index', compact('suppliers'));
    }

    public function updateVerification(Request $request, Company $company): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected,pending'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $company, $validated) {
            $company->update([
                'verification_status' => $validated['status'],
                'verification_notes' => $validated['notes'] ?? null,
                'verified_at' => $validated['status'] === Company::STATUS_APPROVED ? now() : null,
                'verified_by' => $request->user()->id,
            ]);
        });

        $this->notificationService->notifyCompanyUsers(
            $company,
            'Supplier Verification ' . ucfirst($validated['status']),
            "Your company {$company->name} verification status is now {$validated['status']}.",
            'approval',
            route('supplier.dashboard')
        );

        if ($request->expectsJson()) {
            return $this->jsonSuccess("Supplier status updated to {$validated['status']}.", [
                'status' => $company->verification_status,
            ]);
        }

        return back()->with('success', "Supplier verification status updated to {$validated['status']}.");
    }
}
