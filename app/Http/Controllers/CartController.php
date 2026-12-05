<?php

namespace App\Http\Controllers;

use App\Cart;
use App\Product;
use App\Repositories\CartRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Lang;

class CartController extends Controller
{
    public function __construct(protected CartRepository $cart)
    {
    }

    /**
     * Show the signed-in user's cart (route uses the "auth" middleware).
     */
    public function index(Request $request)
    {
        $cart_items = $this->cart->getCartWithSession($request->user()->api_token);

        return view('carts', compact('cart_items'));
    }

    /**
     * Add one unit of a product to the cart (route uses the "auth:api" middleware).
     */
    public function store_item(Request $request): JsonResponse
    {
        $product = Product::find($request->input('item_id'));
        if (! $product) {
            return $this->fail(Lang::get('site.NotFound', ['name' => 'product']));
        }

        $item = Cart::firstOrCreate(
            ['session_id' => $request->user()->api_token, 'product_id' => $product->id],
            ['product_name' => $product->title, 'price' => $product->getRawOriginal('discount_price'), 'qty' => 0]
        );
        $item->increment('qty');

        return $this->success(Lang::get('site.Success', ['operation' => 'Adding item to the cart']));
    }

    /**
     * Remove a product from the cart (route uses the "auth:api" middleware).
     */
    public function delete_item(Request $request): JsonResponse
    {
        $deleted = Cart::where('session_id', $request->user()->api_token)
            ->where('product_id', $request->input('product_id'))
            ->delete();

        if (! $deleted) {
            return $this->fail(Lang::get('site.NotFound', ['name' => 'cart item']));
        }

        return $this->success(Lang::get('site.Success', ['operation' => 'Deleting item']));
    }

    private function success(string $message): JsonResponse
    {
        return response()->json(['success' => 'true', 'message' => $message]);
    }

    private function fail(string $message): JsonResponse
    {
        return response()->json(['success' => 'false', 'message' => $message]);
    }
}
