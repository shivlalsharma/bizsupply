<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use App\Models\WishlistItem;
use App\Traits\JsonResponds;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    use JsonResponds;

    public function index(Request $request): View
    {
        $wishlist = Wishlist::firstOrCreate(['user_id' => $request->user()->id]);
        $items = $wishlist->items()
            ->with(['product.company', 'product.primaryImage', 'product.bulkPrices', 'product.category'])
            ->latest()
            ->paginate(12);

        return view('buyer.wishlist.index', compact('items'));
    }

    public function toggle(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $wishlist = Wishlist::firstOrCreate(['user_id' => $request->user()->id]);

        $existing = WishlistItem::where('wishlist_id', $wishlist->id)
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $inWishlist = false;
            $message = 'Removed from wishlist.';
        } else {
            WishlistItem::create([
                'wishlist_id' => $wishlist->id,
                'product_id' => $product->id,
            ]);
            $inWishlist = true;
            $message = 'Added to wishlist.';
        }

        return $this->jsonSuccess($message, [
            'in_wishlist' => $inWishlist,
            'count' => $wishlist->items()->count(),
        ]);
    }
}
