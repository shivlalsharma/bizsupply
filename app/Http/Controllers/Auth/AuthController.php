<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\User;
use App\Services\NotificationService;
use App\Traits\JsonResponds;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    use JsonResponds;

    public function __construct(
        private readonly NotificationService $notificationService
    ) {
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): JsonResponse|RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            if ($request->expectsJson()) {
                return $this->jsonError('Invalid email or password.', ['email' => ['The provided credentials do not match our records.']], 422);
            }
            return back()->withErrors(['email' => 'The provided credentials do not match our records.'])->onlyInput('email');
        }

        $user = Auth::user();
        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return $this->jsonError('Your account has been deactivated.', null, 403);
            }
            return back()->withErrors(['email' => 'Your account has been deactivated. Contact BizSupply support.']);
        }

        $request->session()->regenerate();
        $redirectTo = $this->dashboardRouteFor($user);

        if ($request->expectsJson()) {
            return $this->jsonSuccess('Welcome back to BizSupply.', ['redirect' => $redirectTo]);
        }

        return redirect()->intended($redirectTo)->with('success', 'Welcome back, ' . $user->name . '!');
    }

    public function showRegister(Request $request): View
    {
        $defaultRole = in_array($request->query('role'), ['buyer', 'supplier'], true)
            ? $request->query('role')
            : 'buyer';

        return view('auth.register', compact('defaultRole'));
    }

    public function register(RegisterRequest $request): JsonResponse|RedirectResponse
    {
        $data = $request->validated();

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'role' => $data['role'],
                'is_active' => true,
                'password' => Hash::make($data['password']),
            ]);

            $slugBase = Str::slug($data['company_name']);
            $slug = $slugBase . '-' . strtolower(Str::random(4));

            $isSupplier = $data['role'] === User::ROLE_SUPPLIER;

            $company = Company::create([
                'name' => $data['company_name'],
                'slug' => $slug,
                'business_type' => $data['business_type'],
                'gst_number' => $data['gst_number'] ?? null,
                'email' => $data['email'],
                'phone' => $data['phone'],
                'city' => $data['city'],
                'state' => $data['state'],
                'verification_status' => $isSupplier ? Company::STATUS_PENDING : Company::STATUS_APPROVED,
                'verified_at' => $isSupplier ? null : now(),
            ]);

            CompanyUser::create([
                'company_id' => $company->id,
                'user_id' => $user->id,
                'designation' => $data['designation'] ?? 'Owner',
                'is_primary' => true,
            ]);

            return $user;
        });

        if ($user->isSupplier()) {
            $this->notificationService->notifyAdmins(
                'New Supplier Registration',
                "{$user->primaryCompany()?->name} registered as a supplier and awaits verification.",
                'approval',
                route('admin.suppliers.index')
            );
        }

        Auth::login($user);
        $request->session()->regenerate();
        $redirectTo = $this->dashboardRouteFor($user);

        if ($request->expectsJson()) {
            return $this->jsonSuccess('Registration completed successfully.', ['redirect' => $redirectTo], 201);
        }

        return redirect($redirectTo)->with('success', 'Your BizSupply account has been created!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have been signed out.');
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        $user = User::where('email', $request->email)->first();
        $token = null;
        if ($user) {
            $token = Password::createToken($user);
        }

        $message = 'If an account matches that email, password reset instructions have been prepared.';
        if ($request->expectsJson()) {
            return $this->jsonSuccess($message, [
                'reset_url' => $token ? route('password.reset', ['token' => $token, 'email' => $request->email]) : null,
            ]);
        }

        return back()->with('status', $message);
    }

    public function showResetPassword(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', 'Password reset successfully. Please sign in.');
        }

        return back()->withErrors(['email' => __($status)]);
    }

    private function dashboardRouteFor(User $user): string
    {
        return match ($user->role) {
            User::ROLE_ADMIN => route('admin.dashboard'),
            User::ROLE_SUPPLIER => route('supplier.dashboard'),
            default => route('buyer.dashboard'),
        };
    }
}
