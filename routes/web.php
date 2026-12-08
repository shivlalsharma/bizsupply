<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MarketplaceController as AdminMarketplaceController;
use App\Http\Controllers\Admin\ProductApprovalController as AdminProductApprovalController;
use App\Http\Controllers\Admin\SupplierApprovalController as AdminSupplierApprovalController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Buyer\CartController as BuyerCartController;
use App\Http\Controllers\Buyer\DashboardController as BuyerDashboardController;
use App\Http\Controllers\Buyer\InquiryController as BuyerInquiryController;
use App\Http\Controllers\Buyer\OrderController as BuyerOrderController;
use App\Http\Controllers\Buyer\QuotationController as BuyerQuotationController;
use App\Http\Controllers\Buyer\WishlistController as BuyerWishlistController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Supplier\DashboardController as SupplierDashboardController;
use App\Http\Controllers\Supplier\InquiryController as SupplierInquiryController;
use App\Http\Controllers\Supplier\OrderController as SupplierOrderController;
use App\Http\Controllers\Supplier\ProductController as SupplierProductController;
use App\Http\Controllers\Supplier\QuotationController as SupplierQuotationController;
use Illuminate\Support\Facades\Route;

// Public Marketplace Routes
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'submitContact'])->middleware('throttle:ajax-mutations')->name('contact.submit');
Route::get('/categories', [PublicController::class, 'categories'])->name('categories.index');
Route::get('/suppliers', [PublicController::class, 'suppliers'])->name('suppliers.index');
Route::get('/suppliers/{company:slug}', [PublicController::class, 'supplierProfile'])->name('suppliers.show');

// Public Product Catalog & AJAX Filtering
Route::get('/products', [CatalogController::class, 'index'])->name('products.index');
Route::get('/products/filter', [CatalogController::class, 'filter'])->name('products.filter');
Route::get('/products/{product:slug}', [CatalogController::class, 'show'])->name('products.show');
Route::get('/products/{product}/calculate-price', [CatalogController::class, 'calculatePrice'])->name('products.calculate-price');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:auth');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:auth');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:auth')->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:auth')->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Shared Authenticated Profile & Notifications
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/user', [ProfileController::class, 'updateUser'])->name('profile.user.update');
    Route::put('/profile/company', [ProfileController::class, 'updateCompany'])->name('profile.company.update');
    Route::post('/profile/addresses', [ProfileController::class, 'storeAddress'])->name('profile.addresses.store');
    Route::delete('/profile/addresses/{address}', [ProfileController::class, 'destroyAddress'])->name('profile.addresses.destroy');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
});

// Buyer Portal Routes
Route::middleware(['auth', 'role:buyer'])->prefix('buyer')->name('buyer.')->group(function () {
    Route::get('/dashboard', [BuyerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [BuyerDashboardController::class, 'stats'])->name('dashboard.stats');

    Route::get('/cart', [BuyerCartController::class, 'index'])->name('cart.index');
    Route::post('/cart/items', [BuyerCartController::class, 'add'])->middleware('throttle:ajax-mutations')->name('cart.add');
    Route::patch('/cart/items/{item}', [BuyerCartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/items/{item}', [BuyerCartController::class, 'destroy'])->name('cart.destroy');
    Route::post('/checkout', [BuyerCartController::class, 'checkout'])->middleware('throttle:ajax-mutations')->name('checkout');

    Route::get('/wishlist', [BuyerWishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle', [BuyerWishlistController::class, 'toggle'])->middleware('throttle:ajax-mutations')->name('wishlist.toggle');

    Route::get('/inquiries', [BuyerInquiryController::class, 'index'])->name('inquiries.index');
    Route::get('/inquiries/{inquiry}', [BuyerInquiryController::class, 'show'])->name('inquiries.show');
    Route::post('/inquiries', [BuyerInquiryController::class, 'store'])->middleware('throttle:ajax-mutations')->name('inquiries.store');

    Route::get('/quotations', [BuyerQuotationController::class, 'index'])->name('quotations.index');
    Route::get('/quotations/compare', [BuyerQuotationController::class, 'compare'])->name('quotations.compare');
    Route::get('/quotations/{quotation}', [BuyerQuotationController::class, 'show'])->name('quotations.show');
    Route::patch('/quotations/{quotation}/respond', [BuyerQuotationController::class, 'respond'])->name('quotations.respond');
    Route::post('/quotations/{quotation}/convert', [BuyerQuotationController::class, 'convertToOrder'])->name('quotations.convert');

    Route::get('/orders', [BuyerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [BuyerOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/cancel', [BuyerOrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/products/{product}/reviews', [BuyerOrderController::class, 'submitReview'])->middleware('throttle:ajax-mutations')->name('reviews.store');
});

// Supplier Portal Routes
Route::middleware(['auth', 'role:supplier'])->prefix('supplier')->name('supplier.')->group(function () {
    Route::get('/dashboard', [SupplierDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [SupplierDashboardController::class, 'stats'])->name('dashboard.stats');

    Route::get('/products', [SupplierProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [SupplierProductController::class, 'create'])->name('products.create');
    Route::post('/products', [SupplierProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [SupplierProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [SupplierProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [SupplierProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/products/{product}/images', [SupplierProductController::class, 'uploadImages'])->name('products.images.upload');
    Route::delete('/products/{product}/images/{image}', [SupplierProductController::class, 'deleteImage'])->name('products.images.delete');

    Route::get('/inquiries', [SupplierInquiryController::class, 'index'])->name('inquiries.index');
    Route::get('/inquiries/{inquiry}', [SupplierInquiryController::class, 'show'])->name('inquiries.show');
    Route::post('/inquiries/{inquiry}/quotations', [SupplierInquiryController::class, 'submitQuotation'])->name('inquiries.quotations.store');

    Route::get('/quotations', [SupplierQuotationController::class, 'index'])->name('quotations.index');
    Route::get('/quotations/{quotation}', [SupplierQuotationController::class, 'show'])->name('quotations.show');

    Route::get('/orders', [SupplierOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [SupplierOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [SupplierOrderController::class, 'updateStatus'])->name('orders.status');
});

// Admin Portal Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [AdminDashboardController::class, 'stats'])->name('dashboard.stats');

    Route::get('/buyers', [AdminUserController::class, 'buyers'])->name('buyers.index');
    Route::patch('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');

    Route::get('/suppliers', [AdminSupplierApprovalController::class, 'index'])->name('suppliers.index');
    Route::patch('/suppliers/{company}/verification', [AdminSupplierApprovalController::class, 'updateVerification'])->name('suppliers.verification');

    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/products', [AdminProductApprovalController::class, 'index'])->name('products.index');
    Route::patch('/products/{product}/approval', [AdminProductApprovalController::class, 'updateApproval'])->name('products.approval');
    Route::patch('/products/{product}/featured', [AdminProductApprovalController::class, 'toggleFeatured'])->name('products.featured');

    Route::get('/inquiries', [AdminMarketplaceController::class, 'inquiries'])->name('inquiries.index');
    Route::get('/quotations', [AdminMarketplaceController::class, 'quotations'])->name('quotations.index');
    Route::get('/orders', [AdminMarketplaceController::class, 'orders'])->name('orders.index');
    Route::patch('/orders/{order}/status', [AdminMarketplaceController::class, 'updateOrderStatus'])->name('orders.status');
    Route::get('/payments', [AdminMarketplaceController::class, 'payments'])->name('payments.index');
    Route::patch('/payments/{payment}/status', [AdminMarketplaceController::class, 'updatePaymentStatus'])->name('payments.status');
    Route::get('/reviews', [AdminMarketplaceController::class, 'reviews'])->name('reviews.index');
    Route::patch('/reviews/{review}/toggle', [AdminMarketplaceController::class, 'toggleReviewApproval'])->name('reviews.toggle');
    Route::get('/reports', [AdminMarketplaceController::class, 'reports'])->name('reports.index');
});
