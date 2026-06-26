<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>

    <div>
        <div class="max-w-7xl mx-auto">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-4">
                Mon Panier
            </h2>
            <?php if(session('success')): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                    <ul class="list-disc pl-5">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <?php if(count($cart) > 0): ?>
                        <table class="w-full text-left table-auto mb-8">
                            <thead>
                                <tr class="bg-gray-50 border-b">
                                    <th class="py-3 px-4 w-16 text-xs font-semibold text-gray-500 uppercase">Image</th>
                                    <th class="py-3 px-4 text-xs font-semibold text-gray-500 uppercase">Produit</th>
                                    <th class="py-3 px-4 text-xs font-semibold text-gray-500 uppercase">Prix</th>
                                    <th class="py-3 px-4 text-xs font-semibold text-gray-500 uppercase">Quantité</th>
                                    <th class="py-3 px-4 text-xs font-semibold text-gray-500 uppercase">Sous-total</th>
                                    <th class="py-3 px-4 text-xs font-semibold text-gray-500 uppercase">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-3 px-4">
                                        <?php if(isset($item['image']) && $item['image']): ?>
                                            <img src="<?php echo e(asset('storage/' . $item['image'])); ?>" class="h-10 w-10 object-cover rounded shadow-sm" alt="img">
                                        <?php else: ?>
                                            <div class="h-10 w-10 bg-gray-200 rounded flex items-center justify-center text-xs text-gray-500">N/A</div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3 px-4 font-medium text-gray-900"><?php echo e($item['nom_produit']); ?></td>
                                    <td class="py-3 px-4 text-gray-600"><?php echo e(number_format($item['prix'], 2)); ?> MAD</td>
                                    <td class="py-3 px-4"><?php echo e($item['quantite']); ?></td>
                                    <td class="py-3 px-4 font-bold text-gray-900"><?php echo e(number_format($item['prix'] * $item['quantite'], 2)); ?> MAD</td>
                                    <td class="py-3 px-4">
                                        <form method="POST" action="<?php echo e(route('cart.remove', $id)); ?>">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-semibold">Retirer</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-right py-4 px-4 font-bold text-lg text-gray-700 border-t">Total:</td>
                                    <td colspan="2" class="py-4 px-4 font-bold text-xl text-indigo-600 border-t"><?php echo e(number_format($total, 2)); ?> MAD</td>
                                </tr>
                            </tfoot>
                        </table>

                        <div class="border-t pt-6 bg-gray-50 p-6 rounded-lg">
                            <h3 class="text-xl font-bold mb-6 text-gray-800">Finaliser la commande</h3>
                            <form method="POST" action="<?php echo e(route('orders.checkout')); ?>" id="checkout-form">
                                <?php echo csrf_field(); ?>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <!-- Informations de Livraison -->
                                    <div>
                                        <h4 class="text-lg font-semibold mb-4 text-gray-700 flex items-center">
                                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                            Informations de Livraison
                                        </h4>
                                        <div class="mb-4">
                                            <label class="block text-gray-700 text-sm font-bold mb-2">Adresse Complète</label>
                                            <textarea name="adresse" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required placeholder="Rue, Ville, Code Postal..."><?php echo e(old('adresse', auth()->user()->adresse)); ?></textarea>
                                        </div>
                                        <div class="mb-4">
                                            <label class="block text-gray-700 text-sm font-bold mb-2">Numéro de Téléphone</label>
                                            <input type="text" name="phone" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required placeholder="06..." value="<?php echo e(old('phone', auth()->user()->phone)); ?>">
                                        </div>
                                    </div>

                                    <!-- Méthode de Paiement -->
                                    <div>
                                        <h4 class="text-lg font-semibold mb-4 text-gray-700 flex items-center">
                                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                            Méthode de Paiement
                                        </h4>
                                        <div class="flex flex-col gap-2">
                                            <div class="flex flex-col lg:flex-row gap-3 w-full">
                                                <!-- COD Option -->
                                                <label class="flex gap-2 items-center p-4 border rounded-lg cursor-pointer transition-colors hover:bg-white border-gray-300 bg-gray-50 w-full" id="label-cod">
                                                    <input type="radio" name="payment_method" value="cod" class="w-5 h-5 text-indigo-600 border-gray-300 focus:ring-indigo-500" checked onchange="toggleCardDetails()">
                                                    <div class="ml-3">
                                                        <span class="block text-sm font-medium text-gray-900">Paiement à la livraison</span>
                                                        <span class="block text-xs text-gray-500">Payez en espèces lors de la réception</span>
                                                    </div>
                                                </label>

                                                <!-- Card Option -->
                                                <label class="flex gap-2 items-center p-4 border rounded-lg cursor-pointer transition-colors hover:bg-white border-gray-300 w-full" id="label-card">
                                                    <input type="radio" name="payment_method" value="card" class="w-5 h-5 text-indigo-600 border-gray-300 focus:ring-indigo-500" onchange="toggleCardDetails()">
                                                    <div class="ml-3">
                                                        <span class="block text-sm font-medium text-gray-900">Carte Bancaire</span>
                                                        <span class="block text-xs text-gray-500">Paiement sécurisé par carte</span>
                                                    </div>
                                                </label>
                                            </div>
                                            

                                            <!-- Card Details Form (Hidden by default) -->
                                            <div id="card-details" class="hidden mt-4 p-4 bg-white border border-gray-200 rounded-lg shadow-inner">
                                                <div class="mb-3">
                                                    <label class="block text-xs font-bold text-gray-700 mb-1">Numéro de Carte</label>
                                                    <input type="text" name="card_number" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" placeholder="0000 0000 0000 0000">
                                                </div>
                                                <div class="flex space-x-4">
                                                    <div class="w-1/2">
                                                        <label class="block text-xs font-bold text-gray-700 mb-1">Expiration</label>
                                                        <input type="text" name="card_expiry" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" placeholder="MM/YY">
                                                    </div>
                                                    <div class="w-1/2">
                                                        <label class="block text-xs font-bold text-gray-700 mb-1">CVC</label>
                                                        <input type="text" name="card_cvc" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" placeholder="123">
                                                    </div>
                                                </div>
                                                <p class="text-xs text-gray-400 mt-3 flex items-center">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                                    Ceci est une simulation, n'entrez pas de vraies données.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-8 pt-6 border-t border-gray-200 text-right">
                                    <button type="submit" class="px-6 py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-lg shadow-md hover:shadow-lg transition duration-150 text-lg">
                                        Confirmer la Commande (<?php echo e(number_format($total, 2)); ?> MAD)
                                    </button>
                                </div>
                            </form>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-12">
                            <svg class="mx-auto h-10 w-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Votre panier est vide</h3>
                            <p class="mt-1 text-sm text-gray-500">Commencez à ajouter des produits pour passer commande.</p>
                            <div class="mt-6">
                                <a href="<?php echo e(route('products.index')); ?>" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                                    Voir les produits
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleCardDetails() {
            const isCard = document.querySelector('input[name="payment_method"][value="card"]').checked;
            const cardDetails = document.getElementById('card-details');
            const labelCod = document.getElementById('label-cod');
            const labelCard = document.getElementById('label-card');

            if (isCard) {
                cardDetails.classList.remove('hidden');
                labelCard.classList.add('bg-white', 'border-indigo-500', 'ring-1', 'ring-indigo-500');
                labelCard.classList.remove('bg-gray-50');
                labelCod.classList.remove('bg-white', 'border-indigo-500', 'ring-1', 'ring-indigo-500');
                labelCod.classList.add('bg-gray-50');
            } else {
                cardDetails.classList.add('hidden');
                labelCod.classList.add('bg-white', 'border-indigo-500', 'ring-1', 'ring-indigo-500');
                labelCod.classList.remove('bg-gray-50');
                labelCard.classList.remove('bg-white', 'border-indigo-500', 'ring-1', 'ring-indigo-500');
                labelCard.classList.add('bg-gray-50');
            }
        }
        
        // Initialize state on load
        document.addEventListener('DOMContentLoaded', function() {
            toggleCardDetails();
        });
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\Users\lenovo\Desktop\fs dev\laravel\gestion_magasin\resources\views/client/cart/index.blade.php ENDPATH**/ ?>