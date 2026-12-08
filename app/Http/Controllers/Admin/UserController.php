<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\JsonResponds;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    use JsonResponds;

    public function buyers(Request $request): View
    {
        $query = User::where('role', User::ROLE_BUYER)->with('companies');

        if ($search = trim((string) $request->query('q'))) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
        }

        $buyers = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users.buyers', compact('buyers'));
    }

    public function toggleStatus(Request $request, User $user): JsonResponse|RedirectResponse
    {
        if ($user->isAdmin()) {
            return $request->expectsJson()
                ? $this->jsonError('Admin accounts cannot be deactivated here.', null, 403)
                : back()->withErrors(['user' => 'Cannot deactivate admin user.']);
        }

        $user->update(['is_active' => ! $user->is_active]);

        $msg = $user->is_active ? 'User activated.' : 'User deactivated.';
        if ($request->expectsJson()) {
            return $this->jsonSuccess($msg, ['is_active' => $user->is_active]);
        }

        return back()->with('success', $msg);
    }
}
