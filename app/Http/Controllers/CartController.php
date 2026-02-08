<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function getSessionId()
    {
        if (!session()->has('cart_session')) {
            session(['cart_session' => uniqid('cart_', true)]);
        }
        return session('cart_session');
    }

    public function index()
    {
        $cartItems = CartItem::with('product')
            ->where('session_id', $this->getSessionId())
            ->get();

        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $cartItem = CartItem::where('session_id', $this->getSessionId())
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            $cartItem->increment('quantity');
        } else {
            CartItem::create([
                'session_id' => $this->getSessionId(),
                'product_id' => $product->id,
                'quantity' => 1
            ]);
        }

        return redirect()->back()->with('success', 'Produit ajouté au panier!');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $cartItem->update(['quantity' => $request->quantity]);
        return redirect()->back()->with('success', 'Panier mis à jour!');
    }

    public function remove(CartItem $cartItem)
    {
        $cartItem->delete();
        return redirect()->back()->with('success', 'Produit retiré du panier!');
    }

    public function count()
    {
        $count = CartItem::where('session_id', $this->getSessionId())->sum('quantity');
        return response()->json(['count' => $count]);
    }
}