<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['prix'] * $item['quantite'];
        }

        if (Auth::user()?->isAdmin()){
            return back()->with('error', 'Admin can not access this page');
        }
        return view('client.cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);
        
        $quantite = $request->input('quantite', 1);
        $current_in_cart = isset($cart[$id]) ? $cart[$id]['quantite'] : 0;

        if ($product->stock < ($current_in_cart + $quantite)) {
            return back()->with('error', 'Stock insuffisant (déjà ' . $current_in_cart . ' dans le panier).');
        }

        
        if (Auth::user()?->isAdmin()){
            return back()->with('error', 'Admin can not add to cart');
        }

        if (isset($cart[$id])) {
            $cart[$id]['quantite'] += $quantite;
        } else {
            $cart[$id] = [
                'nom_produit' => $product->nom_produit,
                'quantite' => $quantite,
                'prix' => $product->prix,
                'id_produit' => $product->id_produit,
                'image' => $product->image
            ];
        }

        session()->put('cart', $cart);
        return back()->with('success', 'Produit ajouté au panier.');
    }

    public function remove($id)
    {
        $cart = session()->get('cart');
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return back()->with('success', 'Produit retiré du panier.');
    }
}
