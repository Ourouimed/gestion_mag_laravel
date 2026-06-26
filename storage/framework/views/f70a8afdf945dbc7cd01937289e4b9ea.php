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
            <div class="relative bg-gradient-to-r from-zinc-950 to-blue-800 h-[80vh] flex items-center justify-center overflow-hidden  p-6 rounded-md text-white">

                <div class="container mx-auto px-6 relative z-10 text-center">
                    <!-- Badge -->
                    <span class="inline-block py-1 px-3 mb-6 text-xs font-medium tracking-widest text-blue-400 uppercase border border-blue-400/30 rounded-full bg-blue-400/10">
                    New Season Drop
                    </span>

                    <!-- Brand & Title -->
                    <h1 class="text-5xl md:text-8xl font-black text-white tracking-tighter mb-6">
                    ULTRA <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-500">MAG</span>
                    </h1>
                    
                    <p class="max-w-xl mx-auto text-zinc-400 text-lg md:text-xl mb-10 leading-relaxed">
                    Elevate your everyday with curated essentials designed for the modern minimalist. Quality without compromise.
                    </p>

                    <!-- CTA Buttons -->
                    <div class="flex mt-4 items-center justify-center gap-4">
                    <a href="#" class="w-full text-blue-600 sm:w-auto px-8 py-4 bg-white text-black font-bold rounded-xl hover:bg-blue-500 hover:text-white transition-all duration-300 transform hover:-translate-y-1 shadow-lg shadow-white/5">
                        Shop Collection
                    </a>
                    
                    <a href="#" class="w-full sm:w-auto px-8 py-4 bg-zinc-900/50 text-white font-bold rounded-xl border border-zinc-800 hover:border-zinc-600 backdrop-blur-md transition-all duration-300">
                        View Lookbook
                    </a>
                    </div>
                </div>
            </div>


            <div class="mb-6 p-4 rounded">
                <form method="GET" action="<?php echo e(route('products.index')); ?>" class="flex space-x-4 justify-between items-center">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Nos Produits
                    </h2>

                    <div class="flex items-center justify-between gap-2">
                        <input type="text" name="search" placeholder="Rechercher..." value="<?php echo e(request('search')); ?>" class="rounded bg-gray-100 border-gray-300">
                        <select name="category" class="rounded bg-gray-100 border-gray-300">
                            <option value="">Toutes les catégories</option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($category->id); ?>" <?php echo e(request('category') == $category->id ? 'selected' : ''); ?>><?php echo e($category->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Filtrer</button>
                    </div>
                    
                </form>
            </div>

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

            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white overflow-hidden sm:rounded-2xl transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl animate-slide-up group" style="animation-delay: <?php echo e($loop->index * 100); ?>ms;">
                    <?php if($product->image): ?>
                        <img src="<?php echo e(asset('storage/' . $product->image)); ?>" class="w-full h-48 object-cover border-b">
                    <?php else: ?>
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500 border-b">Image Indisponible</div>
                    <?php endif; ?>
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-bold"><?php echo e($product->nom_produit); ?></h3>
                        <p class="text-sm text-gray-500"><?php echo e($product->category->name ?? 'Sans Catégorie'); ?></p>
                        <p class="text-xl font-semibold mt-2"><?php echo e(number_format($product->prix, 2)); ?> MAD</p>
                        <p class="text-sm mt-1 <?php echo e($product->stock > 0 ? 'text-green-500' : 'text-red-500'); ?>">
                            <?php echo e($product->stock > 0 ? 'En stock: ' . $product->stock : 'Rupture de stock'); ?>

                        </p>
                        
                        <?php if($product->stock > 0): ?>
                        <form method="POST" action="<?php echo e(route('cart.add', $product->id_produit)); ?>" class="mt-4 flex space-x-2">
                            <?php echo csrf_field(); ?>
                            <?php if(auth()->check() || !auth()->user()?->isAdmin()): ?>
                                <input type="number" name="quantite" value="1" min="1" max="<?php echo e($product->stock); ?>" class="w-16 rounded-xl bg-gray-100 border-gray-300 focus:ring-brand-500 focus:border-brand-500">
                                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-xl w-full shadow-md hover:shadow-lg transition-all duration-300 active:scale-95">
                                    Ajouter
                                </button>
                            <?php endif; ?>
                            
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            
            <div class="mt-6">
                <?php echo e($products->links()); ?>

            </div>


            <div class="w-full my-4">
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-zinc-950 to-blue-800 px-8 py-12 md:px-16 md:py-20 animate-slide-up">
                    
                    <!-- Decorative background blob --> 
                    <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full opacity-50 blur-3xl"></div>

                    <div class="relative grid items-center gap-10 md:grid-cols-2">
                        <!-- Text Content -->
                        <div>
                            <h2 class="font-sans text-3xl font-bold tracking-tight text-white md:text-4xl">
                                Stay in the loop.
                            </h2>
                            <p class="mt-4 text-lg text-brand-200">
                                Get the latest updates, articles, and resources sent straight to your inbox every week.
                            </p>
                        </div>

                        <!-- Form -->
                        <div>
                                <div class="flex flex-col md:flex-row gap-2 items-center">
                                    <input id="email-address" name="email" type="email" required 
                                            class="w-full rounded-xl border-0 bg-white/10 px-5 py-4 text-white placeholder-brand-300 ring-1 ring-inset ring-white/20 focus:ring-2 focus:ring-inset focus:ring-brand-400 sm:text-sm" 
                                            placeholder="Enter your email">
                                    <button
                                        class="flex-none rounded-xl bg-blue-600 px-8 py-4 text-sm font-semibold text-white shadow-sm hover:bg-brand-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-500 transition-all active:scale-95">
                                        Subscribe
                                    </button>
                                </div>
                                <p class="mt-3 text-xs text-gray-400">
                                    We care about your data. Read our <a href="#" class="underline hover:text-white">Privacy Policy</a>.
                                </p>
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
<?php endif; ?><?php /**PATH C:\Users\lenovo\Desktop\fs dev\laravel\gestion_magasin\resources\views/client/products/index.blade.php ENDPATH**/ ?>