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
            <div class="flex items-center justify-between mb-8 gap-4">
                <div>
                    <nav class="flex text-sm text-gray-500 mb-2" aria-label="Breadcrumb">
                        <a href="<?php echo e(route('admin.orders.index')); ?>"
                            class="hover:text-indigo-600 transition">Commandes</a>
                        <span class="mx-2">/</span>
                        <span class="text-gray-800 font-medium">Détails #<?php echo e($order->id_commande); ?></span>
                    </nav>
                    <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                        Commande <span class="text-indigo-600">#<?php echo e($order->id_commande); ?></span>
                    </h2>
                </div>
                <a href="<?php echo e(route('admin.orders.index')); ?>"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                    </svg>
                    Retour
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-8">

                <div class="md:col-span-4 space-y-6">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="p-6">
                            <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-4">Action Requise
                            </h3>
                            <form method="POST" action="<?php echo e(route('admin.orders.update', $order->id_commande)); ?>">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Mettre à jour le
                                            statut</label>
                                        <select name="status"
                                            class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md transition">
                                            <option value="<?php echo e(\App\Models\Order::STATUS_PENDING); ?>" <?php echo e($order->status === \App\Models\Order::STATUS_PENDING ? 'selected' : ''); ?>>
                                                En attente</option>
                                            <option value="<?php echo e(\App\Models\Order::STATUS_PROCESSING); ?>" <?php echo e($order->status === \App\Models\Order::STATUS_PROCESSING ? 'selected' : ''); ?>>En traitement</option>
                                            <option value="<?php echo e(\App\Models\Order::STATUS_SHIPPED); ?>" <?php echo e($order->status === \App\Models\Order::STATUS_SHIPPED ? 'selected' : ''); ?>>
                                                Expédiée</option>
                                            <option value="<?php echo e(\App\Models\Order::STATUS_DELIVERED); ?>" <?php echo e($order->status === \App\Models\Order::STATUS_DELIVERED ? 'selected' : ''); ?>>Livrée</option>
                                            <option value="<?php echo e(\App\Models\Order::STATUS_CANCELLED); ?>" <?php echo e($order->status === \App\Models\Order::STATUS_CANCELLED ? 'selected' : ''); ?>>Annulée</option>
                                        </select>
                                    </div>
                                    <button type="submit"
                                        class="mt-3 w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-bold rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150">
                                        Mettre à jour
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Carte Client -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Client</h3>
                                <span class="bg-indigo-50 text-indigo-700 p-2 rounded-full">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                        </path>
                                    </svg>
                                </span>
                            </div>
                            <div class="space-y-4">
                                <div>
                                    <p class="text-xs text-gray-400 uppercase">Nom Complet</p>
                                    <p class="font-bold text-gray-900"><?php echo e($order->user->name ?? 'Utilisateur inconnu'); ?>

                                    </p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 uppercase">Email</p>
                                    <a href="mailto:<?php echo e($order->user->email); ?>"
                                        class="text-indigo-600 hover:underline font-medium"><?php echo e($order->user->email ?? 'N/A'); ?></a>
                                </div>
                                <div class="pt-4 border-t border-gray-50">
                                    <p class="text-xs text-gray-400 uppercase mb-1">Adresse de livraison</p>
                                    <p class="text-sm text-gray-700 leading-relaxed italic">
                                        <?php echo e($order->user->adresse ?? 'Aucune adresse enregistrée'); ?>

                                    </p>
                                </div>
                                <div class="pt-4 border-t border-gray-50">
                                    <p class="text-xs text-gray-400 uppercase mb-1">Moyen de paiement</p>
                                    <p class="text-sm font-medium text-gray-800 flex items-center">
                                        <?php if($order->payment_method === 'card'): ?>
                                            <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                        <?php else: ?>
                                            <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                        <?php endif; ?>
                                        <?php echo e($order->paymentMethodLabel()); ?>

                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Colonne Droite : Articles & Récap (8/12) -->
                <div class="md:col-span-8 space-y-6">

                    <!-- Liste des produits -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                            <h3 class="font-bold text-gray-800">Articles commandés</h3>
                            <span class="text-sm text-gray-500"><?php echo e($order->orderItems->count()); ?> article(s)</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="text-left bg-gray-50">
                                        <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Produit</th>
                                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">
                                            Qté</th>
                                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">
                                            Unité</th>
                                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">
                                            Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <?php $__currentLoopData = $order->orderItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr class="hover:bg-gray-50 transition duration-75">
                                            <td class="px-6 py-4">
                                                <div class="flex items-center">
                                                    <div class="h-14 w-14 flex-shrink-0">
                                                        <?php if($item->product && $item->product->image): ?>
                                                            <img src="<?php echo e(asset('storage/' . $item->product->image)); ?>"
                                                                class="h-14 w-14 object-cover rounded-lg shadow-sm border border-gray-100">
                                                        <?php else: ?>
                                                            <div
                                                                class="h-14 w-14 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400">
                                                                <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                                    viewBox="0 0 24 24">
                                                                    <path
                                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                                                                        stroke-width="2" stroke-linecap="round"
                                                                        stroke-linejoin="round" />
                                                                </svg>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="ml-4">
                                                        <div class="text-sm font-bold text-gray-900">
                                                            <?php echo e($item->product->nom_produit ?? 'Produit supprimé'); ?></div>
                                                        <div class="text-xs text-gray-500">REF: <?php echo e($item->id_produit); ?>

                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 text-center font-medium text-gray-700">
                                                × <?php echo e($item->quantite); ?>

                                            </td>
                                            <td class="px-6 py-4 text-right text-sm text-gray-600">
                                                <?php echo e(number_format($item->product->prix ?? 0, 2)); ?> MAD
                                            </td>
                                            <td class="px-6 py-4 text-right text-sm font-bold text-gray-900">
                                                <?php echo e(number_format($item->sous_total, 2)); ?> MAD
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Résumé financier interne -->
                        <div class="bg-gray-50 px-6 py-6 border-t border-gray-100">
                            <div class="flex flex-col items-end space-y-2">
                                <div class="flex justify-between w-full max-w-xs text-gray-500">
                                    <span>Date de commande</span>
                                    <span><?php echo e(\Carbon\Carbon::parse($order->date_commande)->format('d/m/Y H:i')); ?></span>
                                </div>
                                <div class="flex justify-between w-full max-w-xs text-gray-500 py-4">
                                    <span>Statut actuel</span>
                                    <span
                                        class="px-2 py-0.5 rounded text-xs font-bold uppercase <?php echo e($order->statusColor()); ?>">
                                        <?php echo e($order->statusLabel()); ?>

                                    </span>
                                </div>
                                <div class="flex justify-between w-full max-w-xs pt-4 border-t border-gray-200">
                                    <span class="text-base font-bold text-gray-900">Montant Total</span>
                                    <span
                                        class="text-2xl font-black text-indigo-600 tracking-tight"><?php echo e(number_format($order->total, 2)); ?>

                                        MAD</span>
                                </div>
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
<?php endif; ?><?php /**PATH C:\Users\lenovo\Desktop\fs dev\laravel\gestion_magasin\resources\views/admin/orders/show.blade.php ENDPATH**/ ?>