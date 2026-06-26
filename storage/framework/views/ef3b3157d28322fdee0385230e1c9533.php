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
               Gestion des Commandes
            </h2>
            <?php if(session('success')): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="w-full text-left table-auto border-collapse">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="border-b py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">ID Cmd</th>
                                <th class="border-b py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Client</th>
                                <th class="border-b py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="border-b py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</th>
                                <th class="border-b py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Statut</th>
                                <th class="border-b py-3 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <a href="<?php echo e(route('admin.orders.show', $order->id_commande)); ?>" class="text-indigo-600 hover:text-indigo-900 font-bold">
                                        #<?php echo e($order->id_commande); ?>

                                    </a>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap text-sm text-gray-700">
                                    <?php echo e($order->user->name ?? 'Inconnu'); ?>

                                </td>
                                <td class="py-4 px-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo e(\Carbon\Carbon::parse($order->date_commande)->format('d/m/Y H:i')); ?>

                                </td>
                                <td class="py-4 px-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                    <?php echo e(number_format($order->total, 2)); ?> MAD
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="px-4 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo e($order->statusColor()); ?>">
                                        <?php echo e($order->statusLabel()); ?>

                                    </span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap text-right">
                                    <div class="flex items-center justify-end space-x-3">
                                        <form method="POST" action="<?php echo e(route('admin.orders.update', $order->id_commande)); ?>" class="flex items-center space-x-2">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PUT'); ?>
                                            <select name="status" class="text-xs shadow-sm border-gray-300 rounded-md py-1 px-2 text-gray-700 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                                <option value="<?php echo e(\App\Models\Order::STATUS_PENDING); ?>" <?php echo e($order->status === \App\Models\Order::STATUS_PENDING ? 'selected' : ''); ?>>En attente</option>
                                                <option value="<?php echo e(\App\Models\Order::STATUS_PROCESSING); ?>" <?php echo e($order->status === \App\Models\Order::STATUS_PROCESSING ? 'selected' : ''); ?>>En traitement</option>
                                                <option value="<?php echo e(\App\Models\Order::STATUS_SHIPPED); ?>" <?php echo e($order->status === \App\Models\Order::STATUS_SHIPPED ? 'selected' : ''); ?>>Expédiée</option>
                                                <option value="<?php echo e(\App\Models\Order::STATUS_DELIVERED); ?>" <?php echo e($order->status === \App\Models\Order::STATUS_DELIVERED ? 'selected' : ''); ?>>Livrée</option>
                                                <option value="<?php echo e(\App\Models\Order::STATUS_CANCELLED); ?>" <?php echo e($order->status === \App\Models\Order::STATUS_CANCELLED ? 'selected' : ''); ?>>Annulée</option>
                                            </select>
                                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-1 px-3 rounded text-xs transition duration-150">
                                                Actualiser
                                            </button>
                                        </form>
                                        <a href="<?php echo e(route('admin.orders.show', $order->id_commande)); ?>" class="text-gray-400 hover:text-gray-600 transition duration-150" title="Voir détails">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                    
                    <div class="mt-4">
                        <?php echo e($orders->links()); ?>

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
<?php /**PATH C:\Users\lenovo\Desktop\fs dev\laravel\gestion_magasin\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>