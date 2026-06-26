<x-app-layout>
    <div>
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-2 mb-8">
                <div class="bg-blue-600 rounded-lg p-6 text-white shadow">
                    <h3 class="text-lg font-bold opacity-80">Total Ventes</h3>
                    <p class="text-3xl mt-2 font-extrabold">{{ number_format($totalVentes, 2) }} MAD</p>
                </div>
                <div class="bg-purple-600 rounded-lg p-6 text-white shadow">
                    <h3 class="text-lg font-bold opacity-80">Commandes Validées</h3>
                    <p class="text-3xl mt-2 font-extrabold">{{ $totalCommandes }}</p>
                </div>
                <div class="bg-red-600 rounded-lg p-6 text-white shadow">
                    <h3 class="text-lg font-bold opacity-80">Produits Faible Stock (< 5)</h3>
                    <p class="text-3xl mt-2 font-extrabold">{{ $produitsFaibleStock->count() }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Top Produits -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="font-bold text-lg mb-4 border-b pb-2">Top 5 Produits Vendus</h3>
                        <ul class="space-y-3">
                            @foreach($topProduits as $prod)
                                <li class="flex justify-between items-center flex-wrap">
                                    <div class="flex items-center gap-3">
                                        <div>
                                            @if($prod->image)
                                            <img src="{{ asset('storage/' . $prod->image) }}" class="h-10 w-10 object-cover rounded shadow-sm" alt="img">
                                            @else
                                                <div class="h-10 w-10 bg-gray-200  rounded flex items-center justify-center text-xs text-gray-500">N/A</div>
                                            @endif
                                        </div>
                                        <span>{{ $prod->nom_produit }}</span>
                                         
                                    </div>
                                    <span class="bg-gray-200  px-3 py-1 rounded text-sm">{{ $prod->total_vendu }} vendus</span>
                                    
                                </li>
                            @endforeach
                            @if(count($topProduits) == 0)
                                <li class="text-gray-500">Aucune vente pour le moment.</li>
                            @endif
                        </ul>
                    </div>
                </div>

                <!-- Alertes Stock -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-red-200 ">
                    <div class="p-6 text-gray-900">
                        <h3 class="font-bold text-lg mb-4 border-b pb-2 text-red-600">Alertes Stock</h3>
                        <ul class="space-y-3">
                            @foreach($produitsFaibleStock as $prod)
                                <li class="flex justify-between items-center">
                                    <span>{{ $prod->nom_produit }}</span>
                                    <span class="bg-red-100 text-red-800 px-3 py-1 rounded text-sm font-bold">Stock: {{ $prod->stock }}</span>
                                </li>
                            @endforeach
                            @if($produitsFaibleStock->count() == 0)
                                <li class="text-green-500">Tous les stocks sont à un niveau adéquat.</li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
