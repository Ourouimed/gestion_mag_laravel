<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalVentes = Order::where('status', 'delivered')->
                              orWhere('payment_method' , 'card')->
                              sum('total');
        $totalCommandes = Order::count();
        $produitsFaibleStock = Product::where('stock', '<', 5)->get();
        
        $topProduits = DB::table('order_items')
            ->join('products', 'order_items.id_produit', '=', 'products.id_produit')
            ->select('products.nom_produit' ,  'products.image', DB::raw('SUM(order_items.quantite) as total_vendu'))
            ->groupBy('products.id_produit', 'products.nom_produit' , 'products.image')
            ->orderByDesc('total_vendu')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('totalVentes', 'totalCommandes', 'produitsFaibleStock', 'topProduits'));
    }
}
