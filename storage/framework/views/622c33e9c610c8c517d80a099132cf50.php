<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title>UltraMag - digital marketplace</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
        
        <style>
            .bg-grid-pattern {
                background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.05) 1px, transparent 0);
                background-size: 40px 40px;
            }
        </style>
    </head>
    <body class="font-sans antialiased text-slate-900 selection:bg-indigo-500 selection:text-white">
        
        <!-- Background Layer -->
        <div class="fixed inset-0 z-[-1] bg-slate-50 transition-colors duration-500">
            <!-- Subtle Mesh Glows -->
            <div class="absolute top-0 -left-4 w-72 h-72 bg-indigo-500/10 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-500/10 rounded-full blur-[120px]"></div>
            <!-- Tech Grid -->
            <div class="absolute inset-0 bg-grid-pattern"></div>
        </div>

        <div class="relative min-h-screen">
            <?php echo $__env->make('layouts.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <!-- Page Heading -->
            <?php if(isset($header)): ?>
                <header class="relative z-10 border-b border-slate-200/60 bg-white/70 backdrop-blur-md">
                    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
                        <div class="flex items-center justify-between">
                            <div class="space-y-1">
                                <?php echo e($header); ?>

                            </div>
                        </div>
                    </div>
                </header>
            <?php endif; ?>

            <!-- Page Content -->
            <main class="relative z-10 max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
                <div class="animate-in fade-in slide-in-from-bottom-4 duration-700">
                    <?php echo e($slot); ?>

                </div>
            </main>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Mobile Menu Toggle
                const mobileMenuBtn = document.getElementById('mobile-menu-btn');
                const mobileMenu = document.getElementById('mobile-menu');
                if (mobileMenuBtn && mobileMenu) {
                    mobileMenuBtn.addEventListener('click', function () {
                        mobileMenu.classList.toggle('hidden');
                    });
                }

                // User Dropdown Toggle
                const dropdownBtn = document.getElementById('user-dropdown-btn');
                const dropdownMenu = document.getElementById('user-dropdown-menu');
                if (dropdownBtn && dropdownMenu) {
                    dropdownBtn.addEventListener('click', function (e) {
                        e.stopPropagation();
                        dropdownMenu.classList.toggle('hidden');
                    });
                    document.addEventListener('click', function (e) {
                        if (!dropdownBtn.contains(e.target) && !dropdownMenu.contains(e.target)) {
                            dropdownMenu.classList.add('hidden');
                        }
                    });
                }

                // Flash Messages Fade Out
                const flashMessages = document.querySelectorAll('.flash-message');
                flashMessages.forEach(msg => {
                    setTimeout(() => {
                        msg.style.transition = 'opacity 0.5s ease';
                        msg.style.opacity = '0';
                        setTimeout(() => msg.remove(), 500);
                    }, 2000);
                });
            });

            // Modals
            window.openModal = function(id) {
                const modal = document.getElementById(id);
                if(modal) {
                    modal.classList.remove('hidden');
                    document.body.classList.add('overflow-y-hidden');
                }
            };
            window.closeModal = function(id) {
                const modal = document.getElementById(id);
                if(modal) {
                    modal.classList.add('hidden');
                    document.body.classList.remove('overflow-y-hidden');
                }
            };
        </script>
    </body>
</html><?php /**PATH C:\Users\lenovo\Desktop\fs dev\laravel\gestion_magasin\resources\views/layouts/app.blade.php ENDPATH**/ ?>