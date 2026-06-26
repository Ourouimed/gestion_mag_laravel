<nav class="sticky top-0 z-50 bg-white/70 backdrop-blur-lg border-b border-slate-200/50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="/dashboard" class="text-xl font-semibold text-blue-600">
                        UltraMag
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex items-center gap-3">
                    <?php if(auth()->check() && auth()->user()->isAdmin()): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php echo e(request()->routeIs('admin.dashboard') ? 'text-indigo-600' : 'text-slate-600 hover:text-slate-900'); ?> relative"
                            class="text-sm font-medium">
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                                <?php echo e(__('Admin')); ?>

                            </span>
                        </a>
                        <a href="<?php echo e(route('admin.products.index')); ?>" class="<?php echo e(request()->routeIs('admin.products.*') ? 'text-indigo-600' : 'text-slate-600 hover:text-slate-900'); ?> relative">
                            <?php echo e(__('Produits')); ?>

                        </a>
                        <a href="<?php echo e(route('admin.categories.index')); ?>" class="<?php echo e(request()->routeIs('admin.categories.*') ? 'text-indigo-600' : 'text-slate-600 hover:text-slate-900'); ?> relative">
                            <?php echo e(__('Catégories')); ?>

                        </a>
                        <a href="<?php echo e(route('admin.orders.index')); ?>" class="<?php echo e(request()->routeIs('admin.orders.*') ? 'text-indigo-600' : 'text-slate-600 hover:text-slate-900'); ?> relative">
                            <?php echo e(__('Commandes')); ?>

                        </a>
                    <?php endif; ?>

                    <?php if(!auth()->check() || !auth()->user()->isAdmin()): ?>
                        <a href="<?php echo e(route('products.index')); ?>" class="<?php echo e(request()->routeIs('products.index') ? 'text-indigo-600' : 'text-slate-600 hover:text-slate-900'); ?> relative">
                            <?php echo e(__('Boutique')); ?>

                        </a>

                        <a href="<?php echo e(route('cart.index')); ?>"
                            class="<?php echo e(request()->routeIs('cart.index') ? 'text-indigo-600' : 'text-slate-600 hover:text-slate-900'); ?> relative">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                                <?php echo e(__('Panier')); ?>

                            </span>
                            <?php $cartCount = collect(session('cart', []))->sum('quantite'); ?>
                            <?php if($cartCount > 0): ?>
                                <span
                                    class="absolute -top-1 -right-3 flex h-4 w-4 items-center justify-center rounded-full bg-indigo-600 text-[10px] font-bold text-white shadow-sm ring-2 ring-white">
                                    <?php echo e($cartCount); ?>

                                </span>
                            <?php endif; ?>
                        </a>

                        <?php if(auth()->guard()->check()): ?>
                            <a href="<?php echo e(route('orders.index')); ?>" class="<?php echo e(request()->routeIs('orders.index') ? 'text-indigo-600' : 'text-slate-600 hover:text-slate-900'); ?> relative">
                                <?php echo e(__('Mes Commandes')); ?>

                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <div class="ms-3 relative">
                    <button id="user-dropdown-btn"
                        class="inline-flex items-center px-4 py-2 border border-slate-200/50 text-sm leading-4 font-medium rounded-full text-slate-600 bg-white/40 hover:bg-white transition duration-150 ease-in-out backdrop-blur-sm shadow-sm">
                        <div class="flex items-center gap-2">
                            <div
                                class="h-6 w-6 rounded-full bg-indigo-500/20 flex items-center justify-center text-indigo-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <?php if(auth()->guard()->check()): ?> <?php echo e(Auth::user()->name); ?> <?php endif; ?>
                        </div>
                        <svg class="ms-2 -me-0.5 h-4 w-4 opacity-50" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>

                    <!-- Dropdown Content -->
                    <div id="user-dropdown-menu"
                        class="hidden absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 py-1 z-50">
                        <div class="block px-4 py-2 text-xs text-slate-400">
                            <?php echo e(__('Gestion Compte')); ?>

                        </div>
                        <?php if(auth()->guard()->check()): ?>
                            <a href="<?php echo e(route('profile.edit')); ?>"
                                class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100">
                                <?php echo e(__('Profile')); ?>

                            </a>
                            <div class="border-t border-slate-100"></div>
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit"
                                    class="block w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-slate-100">
                                    <?php echo e(__('Se déconnecter')); ?>

                                </button>
                            </form>
                        <?php endif; ?>
                        <?php if(auth()->guard()->guest()): ?>
                            <a href="<?php echo e(route('login')); ?>"
                                class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100">
                                <?php echo e(__('Se connecter')); ?>

                            </a>
                            <a href="<?php echo e(route('register')); ?>"
                                class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100">
                                <?php echo e(__('S\'inscrire')); ?>

                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button id="mobile-menu-btn"
                    class="inline-flex items-center justify-center p-2 rounded-lg text-slate-400 hover:bg-slate-100 transition duration-150">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div id="mobile-menu" class="hidden sm:hidden bg-white/95 backdrop-blur-xl border-t border-slate-100">
        <div class="pt-2 pb-3 space-y-1">
            <?php if(auth()->check() && auth()->user()->isAdmin()): ?>
                <a href="<?php echo e(route('admin.dashboard')); ?>"
                    class="block px-4 py-2 text-base font-medium <?php echo e(request()->routeIs('admin.dashboard') ? 'text-indigo-600 bg-indigo-50' : 'text-slate-700 hover:bg-slate-100'); ?>">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <?php echo e(__('Admin')); ?>

                    </span>
                </a>
                <a href="<?php echo e(route('admin.products.index')); ?>"
                    class="block px-4 py-2 text-base font-medium <?php echo e(request()->routeIs('admin.products.*') ? 'text-indigo-600 bg-indigo-50' : 'text-slate-700 hover:bg-slate-100'); ?>">
                    <?php echo e(__('Produits')); ?>

                </a>
                <a href="<?php echo e(route('admin.categories.index')); ?>"
                    class="block px-4 py-2 text-base font-medium <?php echo e(request()->routeIs('admin.categories.*') ? 'text-indigo-600 bg-indigo-50' : 'text-slate-700 hover:bg-slate-100'); ?>">
                    <?php echo e(__('Catégories')); ?>

                </a>
                <a href="<?php echo e(route('admin.orders.index')); ?>"
                    class="block px-4 py-2 text-base font-medium <?php echo e(request()->routeIs('admin.orders.*') ? 'text-indigo-600 bg-indigo-50' : 'text-slate-700 hover:bg-slate-100'); ?>">
                    <?php echo e(__('Commandes')); ?>

                </a>
            <?php endif; ?>

            <?php if(!auth()->check() || !auth()->user()->isAdmin()): ?>
                <a href="<?php echo e(route('products.index')); ?>"
                    class="block px-4 py-2 text-base font-medium <?php echo e(request()->routeIs('products.index') ? 'text-indigo-600 bg-indigo-50' : 'text-slate-700 hover:bg-slate-100'); ?>">
                    <?php echo e(__('Boutique')); ?>

                </a>
                
                <a href="<?php echo e(route('cart.index')); ?>"
                    class="block px-4 py-2 text-base font-medium <?php echo e(request()->routeIs('cart.index') ? 'text-indigo-600 bg-indigo-50' : 'text-slate-700 hover:bg-slate-100'); ?>">
                    <div class="flex items-center justify-between">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            <?php echo e(__('Panier')); ?>

                        </span>
                        <?php $cartCount = collect(session('cart', []))->sum('quantite'); ?>
                        <?php if($cartCount > 0): ?>
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-indigo-600 text-xs font-bold text-white">
                                <?php echo e($cartCount); ?>

                            </span>
                        <?php endif; ?>
                    </div>
                </a>

                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('orders.index')); ?>"
                        class="block px-4 py-2 text-base font-medium <?php echo e(request()->routeIs('orders.index') ? 'text-indigo-600 bg-indigo-50' : 'text-slate-700 hover:bg-slate-100'); ?>">
                        <?php echo e(__('Mes Commandes')); ?>

                    </a>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <div class="pt-4 pb-1 border-t border-slate-200">
            <div class="px-4 flex items-center gap-3">
                <div class="h-10 w-10 rounded-full bg-indigo-500/10 flex items-center justify-center text-indigo-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
                <div>
                    <div class="font-medium text-base text-slate-800"><?php if(auth()->guard()->check()): ?> <?php echo e(Auth::user()->name); ?> <?php endif; ?></div>
                    <div class="font-medium text-sm text-slate-500"><?php if(auth()->guard()->check()): ?> <?php echo e(Auth::user()->email); ?> <?php endif; ?></div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <a href="<?php echo e(route('profile.edit')); ?>"
                    class="block px-4 py-2 text-base font-medium text-slate-700 hover:bg-slate-100">
                    <?php echo e(__('Profile')); ?>

                </a>

                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit"
                        class="block w-full text-left px-4 py-2 text-base font-medium text-red-500 hover:bg-slate-100">
                        <?php echo e(__('Log Out')); ?>

                    </button>
                </form>
            </div>
        </div>
    </div>
</nav><?php /**PATH C:\Users\lenovo\Desktop\fs dev\laravel\gestion_magasin\resources\views/layouts/navigation.blade.php ENDPATH**/ ?>