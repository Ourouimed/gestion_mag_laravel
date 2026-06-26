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
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                        Détails de la Commande #<?php echo e($order->id_commande); ?>

                    </h2>
                    <p class="text-sm text-gray-500 mt-1">Passée le <?php echo e(\Carbon\Carbon::parse($order->date_commande)->format('d/m/Y H:i')); ?></p>
                </div>
                <a href="<?php echo e(route('orders.index')); ?>" class="bg-white border border-gray-300 text-gray-700 font-bold py-2 px-4 rounded hover:bg-gray-50 transition duration-150 shadow-sm">
                    Retour à mes commandes
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6">
                    <!-- Status and Summary -->
                    <div class="flex flex-wrap justify-start items-start mb-8 gap-4">
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-100 min-w-[200px]">
                            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Statut de livraison</h3>
                            <div class="flex items-center">
                                <span class="px-3 py-1 <?php echo e($order->statusColor()); ?> text-sm font-bold rounded-full">
                                    <?php echo e($order->statusLabel()); ?>

                                </span>
                            </div>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-100 min-w-[200px]">
                            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Moyen de paiement</h3>
                            <p class="text-gray-700 font-medium text-sm flex items-center">
                                <?php if($order->payment_method === 'card'): ?>
                                    <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                <?php else: ?>
                                    <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                <?php endif; ?>
                                <?php echo e($order->paymentMethodLabel()); ?>

                            </p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-100 flex-grow max-w-sm">
                            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Adresse de livraison</h3>
                            <p class="text-gray-700 italic text-sm"><?php echo e($order->user->adresse ?? 'Non spécifiée'); ?></p>
                        </div>
                    </div>

                    <!-- Products Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-left mb-6">
                            <thead>
                                <tr class="text-gray-400 text-xs font-bold uppercase tracking-wider border-b border-gray-100">
                                    <th class="pb-4 pl-2">Article</th>
                                    <th class="pb-4 text-center">Quantité</th>
                                    <th class="pb-4 text-right">Prix Unitaire</th>
                                    <th class="pb-4 text-right pr-2">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                <?php $__currentLoopData = $order->orderItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="py-4 pl-2">
                                        <div class="flex items-center">
                                            <?php if($item->product && $item->product->image): ?>
                                                <img src="<?php echo e(asset('storage/' . $item->product->image)); ?>" alt="<?php echo e($item->product->nom_produit); ?>" class="w-16 h-16 object-cover rounded-lg shadow-sm mr-4">
                                            <?php else: ?>
                                                <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
                                                    <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <p class="font-bold text-gray-800"><?php echo e($item->product->nom_produit ?? 'Produit non disponible'); ?></p>
                                                <p class="text-xs text-gray-500"><?php echo e($item->product->category->name ?? 'Catégorie inconnue'); ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 text-center font-medium text-gray-700">
                                        <?php echo e($item->quantite); ?>

                                    </td>
                                    <td class="py-4 text-right text-gray-600">
                                        <?php echo e(number_format($item->product->prix ?? 0, 2)); ?> MAD
                                    </td>
                                    <td class="py-4 text-right font-bold text-gray-900 pr-2">
                                        <?php echo e(number_format($item->sous_total, 2)); ?> MAD
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Order Total -->
                    <div class="flex justify-end border-t border-gray-100 pt-6">
                        <div class="w-full max-w-xs space-y-3">
                            <div class="flex justify-between text-gray-500">
                                <span>Sous-total</span>
                                <span><?php echo e(number_format($order->total, 2)); ?> MAD</span>
                            </div>
                            <div class="flex justify-between text-gray-500">
                                <span>Livraison</span>
                                <span class="text-green-600 font-medium">Gratuite</span>
                            </div>
                            <div class="flex justify-between items-center pt-3 border-t border-gray-100">
                                <span class="text-lg font-bold text-gray-900">Total TTC</span>
                                <span class="text-2xl font-black text-indigo-600"><?php echo e(number_format($order->total, 2)); ?> MAD</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
<?php /**PATH C:\Users\lenovo\Desktop\fs dev\laravel\gestion_magasin\resources\views/client/orders/show.blade.php ENDPATH**/ ?>