<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddressRequest;
use App\Http\Requests\CompanyProfileRequest;
use App\Models\Address;
use App\Models\Company;
use App\Traits\JsonResponds;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    use JsonResponds;

    public function edit(Request $request): View
    {
        $user = $request->user();
        $company = $user->primaryCompany();
        $addresses = Address::where('user_id', $user->id)
            ->when($company, fn ($q) => $q->orWhere('company_id', $company->id))
            ->latest()
            ->get();

        return view('profile.edit', compact('user', 'company', 'addresses'));
    }

    public function updateUser(Request $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:20'],
            'current_password' => ['nullable', 'string'],
            'new_password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (! empty($validated['new_password'])) {
            if (empty($validated['current_password']) || ! Hash::check($validated['current_password'], $user->password)) {
                if ($request->expectsJson()) {
                    return $this->jsonError('Current password is incorrect.', ['current_password' => ['Current password does not match.']]);
                }
                return back()->withErrors(['current_password' => 'Current password does not match.']);
            }
            $user->password = Hash::make($validated['new_password']);
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'];
        $user->save();

        if ($request->expectsJson()) {
            return $this->jsonSuccess('Personal profile updated successfully.', ['user' => $user]);
        }

        return back()->with('success', 'Personal profile updated successfully.');
    }

    public function updateCompany(CompanyProfileRequest $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $company = $user->primaryCompany();

        if (! $company) {
            return $request->expectsJson()
                ? $this->jsonError('No associated company profile found.', null, 404)
                : back()->withErrors(['company' => 'No associated company profile found.']);
        }

        Gate::authorize('update', $company);
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            if ($company->logo && ! str_starts_with($company->logo, 'http')) {
                Storage::disk('public')->delete($company->logo);
            }
            $data['logo'] = $request->file('logo')->store('companies/logos', 'public');
        }

        if ($request->hasFile('banner')) {
            if ($company->banner && ! str_starts_with($company->banner, 'http')) {
                Storage::disk('public')->delete($company->banner);
            }
            $data['banner'] = $request->file('banner')->store('companies/banners', 'public');
        }

        $company->update($data);

        if ($request->expectsJson()) {
            return $this->jsonSuccess('Company profile updated successfully.', ['company' => $company->fresh()]);
        }

        return back()->with('success', 'Company profile updated successfully.');
    }

    public function storeAddress(AddressRequest $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();
        $data['user_id'] = $user->id;
        $data['company_id'] = $user->primaryCompany()?->id;
        $data['country'] = 'India';
        $data['is_default'] = $request->boolean('is_default');

        if ($data['is_default']) {
            Address::where('user_id', $user->id)->update(['is_default' => false]);
        }

        $address = Address::create($data);

        if ($request->expectsJson()) {
            return $this->jsonSuccess('Address added successfully.', ['address' => $address], 201);
        }

        return back()->with('success', 'Address added successfully.');
    }

    public function destroyAddress(Request $request, Address $address): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $companyIds = $user->companies()->pluck('companies.id')->toArray();

        if ($address->user_id !== $user->id && ! in_array($address->company_id, $companyIds, true)) {
            abort(403);
        }

        $address->delete();

        if ($request->expectsJson()) {
            return $this->jsonSuccess('Address removed successfully.');
        }

        return back()->with('success', 'Address removed.');
    }
}
