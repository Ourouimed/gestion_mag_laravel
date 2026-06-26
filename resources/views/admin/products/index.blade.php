<x-app-layout>
    <div>
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Gestion des Produits
                </h2>
                <a href="{{ route('admin.products.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Ajouter un produit
                </a>
            </div>
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="w-full text-left table-auto">
                        <thead>
                            <tr>
                                <th class="border-b py-2">ID</th>
                                <th class="border-b py-2 w-16">Image</th>
                                <th class="border-b py-2">Nom</th>
                                <th class="border-b py-2">Catégorie</th>
                                <th class="border-b py-2">Prix</th>
                                <th class="border-b py-2">Stock</th>
                                <th class="border-b py-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                            <tr>
                                <td class="py-3 border-b">{{ $product->id_produit }}</td>
                                <td class="py-3 border-b">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" class="h-10 w-10 object-cover rounded shadow-sm" alt="img">
                                    @else
                                        <div class="h-10 w-10 bg-gray-200  rounded flex items-center justify-center text-xs text-gray-500">N/A</div>
                                    @endif
                                </td>
                                <td class="py-3 border-b font-semibold">{{ $product->nom_produit }}</td>
                                <td class="py-3 border-b">{{ $product->category->name ?? '-' }}</td>
                                <td class="py-3 border-b">{{ number_format($product->prix, 2) }} MAD</td>
                                <td class="py-3 border-b">
                                    <span class="{{ $product->stock < 5 ? 'text-red-500 font-bold' : '' }}">
                                        {{ $product->stock }}
                                    </span>
                                </td>
                                <td class="py-3 border-b">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('admin.products.edit', $product->id_produit) }}" class="text-blue-500 hover:text-blue-700">Modifier</a>
                                        <form method="POST" action="{{ route('admin.products.destroy', $product->id_produit) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                    <div class="mt-4">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
