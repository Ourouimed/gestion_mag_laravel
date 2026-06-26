<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()->with('orderItems.product')->latest('date_commande')->get();
        return view('client.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->id_client !== auth()->id()) {
            abort(403);
        }
        $order->load('orderItems.product');
        return view('client.orders.show', compact('order'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'adresse' => 'required|string|max:500',
            'payment_method' => 'required|in:cod,card',
            // Basic simulation validation
            'card_number' => 'required_if:payment_method,card',
            'card_expiry' => 'required_if:payment_method,card',
            'card_cvc' => 'required_if:payment_method,card',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Votre panier est vide.');
        }

        auth()->user()->update(['adresse' => $request->adresse]);

        DB::beginTransaction();
        try {
            $order = Order::create([
                'id_client' => auth()->id(),
                'status' => 'pending',
                'payment_method' => $request->payment_method,
            ]);

            foreach ($cart as $id => $details) {
                OrderItem::create([
                    'id_commande' => $order->id_commande,
                    'id_produit' => $id,
                    'quantite' => $details['quantite'],
                ]);
            }

            // In a real scenario, charge the card here before validating.
            // For simulation, we just validate it directly.
            $order->update(['status' => 'validated']);
            
            DB::commit();
            session()->forget('cart');
            return redirect()->route('orders.index')->with('success', 'Commande validée avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la validation : ' . $e->getMessage());
        }
    }
}
