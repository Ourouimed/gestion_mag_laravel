<x-app-layout>
    <div>
        <div class="max-w-2xl mx-auto">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ isset($product) ? 'Modifier le Produit' : 'Ajouter un Produit' }}
            </h2>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ isset($product) ? route('admin.products.update', $product->id_produit) : route('admin.products.store') }}" enctype="multipart/form-data">
                    @csrf
                    @if(isset($product))
                        @method('PUT')
                    @endif

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nom du Produit</label>
                        <input type="text" name="nom_produit" value="{{ old('nom_produit', $product->nom_produit ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Catégorie</label>
                        <select name="category_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                            <option value="">Sélectionner une catégorie</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ (old('category_id', $product->category_id ?? '') == $cat->id) ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Prix (MAD)</label>
                            <input type="number" step="0.01" name="prix" value="{{ old('prix', $product->prix ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Stock Initial</label>
                            <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Image du Produit</label>
                        @if(isset($product) && $product->image)
                            <div class="mb-3 flex items-start space-x-4">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="Image" class="h-32 w-32 object-cover rounded shadow-md border">
                                <button type="button" onclick="if(confirm('Supprimer cette image ?')) document.getElementById('remove-image-form').submit();" class="text-sm text-red-600 hover:text-red-800 flex items-center bg-red-50 px-3 py-1.5 rounded transition">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    Supprimer l'image
                                </button>
                            </div>
                        @endif
                        <input type="file" name="image" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" accept="image/*">
                    </div>

                    <div class="flex items-center justify-end">
                        <a href="{{ route('admin.products.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">Annuler</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            {{ isset($product) ? 'Mettre à jour' : 'Enregistrer' }}
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>

@if(isset($product) && $product->image)
    <form id="remove-image-form" method="POST" action="{{ route('admin.products.removeImage', $product->id_produit) }}" class="hidden">
        @csrf
        @method('DELETE')
    </form>
@endif
