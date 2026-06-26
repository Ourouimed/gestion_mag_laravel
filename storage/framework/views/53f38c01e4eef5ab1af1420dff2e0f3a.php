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
            <div class="grid grid-cols-1 md:grid-cols-3 gap-2 mb-8">
                <div class="bg-blue-600 rounded-lg p-6 text-white shadow">
                    <h3 class="text-lg font-bold opacity-80">Total Ventes</h3>
                    <p class="text-3xl mt-2 font-extrabold"><?php echo e(number_format($totalVentes, 2)); ?> MAD</p>
                </div>
                <div class="bg-purple-600 rounded-lg p-6 text-white shadow">
                    <h3 class="text-lg font-bold opacity-80">Commandes Validées</h3>
                    <p class="text-3xl mt-2 font-extrabold"><?php echo e($totalCommandes); ?></p>
                </div>
                <div class="bg-red-600 rounded-lg p-6 text-white shadow">
                    <h3 class="text-lg font-bold opacity-80">Produits Faible Stock (< 5)</h3>
                    <p class="text-3xl mt-2 font-extrabold"><?php echo e($produitsFaibleStock->count()); ?></p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Top Produits -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="font-bold text-lg mb-4 border-b pb-2">Top 5 Produits Vendus</h3>
                        <ul class="space-y-3">
                            <?php $__currentLoopData = $topProduits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="flex justify-between items-center flex-wrap">
                                    <div class="flex items-center gap-3">
                                        <div>
                                            <?php if($prod->image): ?>
                                            <img src="<?php echo e(asset('storage/' . $prod->image)); ?>" class="h-10 w-10 object-cover rounded shadow-sm" alt="img">
                                            <?php else: ?>
                                                <div class="h-10 w-10 bg-gray-200  rounded flex items-center justify-center text-xs text-gray-500">N/A</div>
                                            <?php endif; ?>
                                        </div>
                                        <span><?php echo e($prod->nom_produit); ?></span>
                                         
                                    </div>
                                    <span class="bg-gray-200  px-3 py-1 rounded text-sm"><?php echo e($prod->total_vendu); ?> vendus</span>
                                    
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php if(count($topProduits) == 0): ?>
                                <li class="text-gray-500">Aucune vente pour le moment.</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>

                <!-- Alertes Stock -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-red-200 ">
                    <div class="p-6 text-gray-900">
                        <h3 class="font-bold text-lg mb-4 border-b pb-2 text-red-600">Alertes Stock</h3>
                        <ul class="space-y-3">
                            <?php $__currentLoopData = $produitsFaibleStock; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="flex justify-between items-center">
                                    <span><?php echo e($prod->nom_produit); ?></span>
                                    <span class="bg-red-100 text-red-800 px-3 py-1 rounded text-sm font-bold">Stock: <?php echo e($prod->stock); ?></span>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php if($produitsFaibleStock->count() == 0): ?>
                                <li class="text-green-500">Tous les stocks sont à un niveau adéquat.</li>
                            <?php endif; ?>
                        </ul>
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
<?php /**PATH C:\Users\lenovo\Desktop\fs dev\laravel\gestion_magasin\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>