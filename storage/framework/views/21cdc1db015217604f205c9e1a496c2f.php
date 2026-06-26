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
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Gestion des Produits
                </h2>
                <a href="<?php echo e(route('admin.products.create')); ?>" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Ajouter un produit
                </a>
            </div>
            <?php if(session('success')): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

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
                            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="py-3 border-b"><?php echo e($product->id_produit); ?></td>
                                <td class="py-3 border-b">
                                    <?php if($product->image): ?>
                                        <img src="<?php echo e(asset('storage/' . $product->image)); ?>" class="h-10 w-10 object-cover rounded shadow-sm" alt="img">
                                    <?php else: ?>
                                        <div class="h-10 w-10 bg-gray-200  rounded flex items-center justify-center text-xs text-gray-500">N/A</div>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 border-b font-semibold"><?php echo e($product->nom_produit); ?></td>
                                <td class="py-3 border-b"><?php echo e($product->category->name ?? '-'); ?></td>
                                <td class="py-3 border-b"><?php echo e(number_format($product->prix, 2)); ?> MAD</td>
                                <td class="py-3 border-b">
                                    <span class="<?php echo e($product->stock < 5 ? 'text-red-500 font-bold' : ''); ?>">
                                        <?php echo e($product->stock); ?>

                                    </span>
                                </td>
                                <td class="py-3 border-b">
                                    <div class="flex space-x-2">
                                        <a href="<?php echo e(route('admin.products.edit', $product->id_produit)); ?>" class="text-blue-500 hover:text-blue-700">Modifier</a>
                                        <form method="POST" action="<?php echo e(route('admin.products.destroy', $product->id_produit)); ?>" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="text-red-500 hover:text-red-700">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                    
                    <div class="mt-4">
                        <?php echo e($products->links()); ?>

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
<?php /**PATH C:\Users\lenovo\Desktop\fs dev\laravel\gestion_magasin\resources\views/admin/products/index.blade.php ENDPATH**/ ?>