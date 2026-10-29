<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

?>

<div class="min-h-screen bg-slate-50 dark:bg-midnight-950 flex items-center justify-center p-6 relative overflow-hidden">
    
    <!-- Background Elements -->
    <div class="absolute inset-0 opacity-40">
        <img src="<?php echo e(asset('images/zelab_background.png')); ?>" alt="Logistics background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-midnight-950 via-transparent to-midnight-950"></div>
    </div>

    <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-midnight-600/10 blur-[120px] rounded-full"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-white/5 blur-[120px] rounded-full"></div>

    <div class="relative w-full max-w-[480px] z-10 animate-in">
        
        <!-- Header -->
        <div class="flex flex-col items-center mb-4">
            <img src="<?php echo e(asset('images/test_crop.png')); ?>" alt="Zelabs Logo" class="h-20 mb-2 transition-transform hover:scale-105 duration-300">
            <p class="text-slate-400 text-xs">Gestion Logistique Intelligente</p>
        </div>

        <!-- Login Card -->
        <div class="glass-card rounded-[32px] p-8 sm:p-10">
            <div class="mb-8">
                <h2 class="text-2xl font-semibold text-slate-900 dark:text-white">Connexion</h2>
                <p class="text-slate-400 text-sm mt-1">Bon retour ! Veuillez entrer vos accès.</p>
            </div>

            <!-- Session Status -->
            <?php if (isset($component)) { $__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth-session-status','data' => ['class' => 'mb-4','status' => session('status')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth-session-status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mb-4','status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(session('status'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5)): ?>
<?php $attributes = $__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5; ?>
<?php unset($__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5)): ?>
<?php $component = $__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5; ?>
<?php unset($__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5); ?>
<?php endif; ?>

            <form wire:submit="login" class="space-y-6">
                <!-- Email Address -->
                <div class="space-y-2">
                    <label for="email" class="text-xs font-medium text-slate-700 dark:text-slate-300 uppercase tracking-widest ml-1">Email professionnel</label>
                    <div class="relative flex items-center transition-all duration-200 border border-white/10 rounded-2xl bg-black/40 input-focus">
                        <span class="absolute left-4 text-slate-500">
                            <i class="ti ti-mail text-xl"></i>
                        </span>
                        <input wire:model="form.email" type="email" id="email" name="email" required autofocus autocomplete="username" placeholder="votre@zelabs.com" class="w-full bg-transparent border-none py-4 pl-12 pr-4 text-slate-900 dark:text-white placeholder-slate-600 focus:ring-0 outline-none">
                    </div>
                    <?php if (isset($component)) { $__componentOriginalf94ed9c5393ef72725d159fe01139746 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf94ed9c5393ef72725d159fe01139746 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-error','data' => ['messages' => $errors->get('form.email'),'class' => 'mt-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['messages' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->get('form.email')),'class' => 'mt-2']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $attributes = $__attributesOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__attributesOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $component = $__componentOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__componentOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
                </div>

                <!-- Password -->
                <div class="space-y-2">
                    <div class="flex justify-between items-center ml-1">
                        <label for="password" class="text-xs font-medium text-slate-700 dark:text-slate-300 uppercase tracking-widest">Mot de passe</label>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('password.request')): ?>
                            <a href="<?php echo e(route('password.request')); ?>" class="text-xs font-medium text-midnight-400 hover:text-slate-900 dark:text-white transition-colors" wire:navigate>
                                Oublié ?
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="relative flex items-center transition-all duration-200 border border-white/10 rounded-2xl bg-black/40 input-focus">
                        <span class="absolute left-4 text-slate-500">
                            <i class="ti ti-lock text-xl"></i>
                        </span>
                        <input wire:model="form.password" type="password" id="password" name="password" required autocomplete="current-password" placeholder="••••••••••••" class="w-full bg-transparent border-none py-4 pl-12 pr-4 text-slate-900 dark:text-white placeholder-slate-600 focus:ring-0 outline-none">
                    </div>
                    <?php if (isset($component)) { $__componentOriginalf94ed9c5393ef72725d159fe01139746 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf94ed9c5393ef72725d159fe01139746 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-error','data' => ['messages' => $errors->get('form.password'),'class' => 'mt-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['messages' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->get('form.password')),'class' => 'mt-2']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $attributes = $__attributesOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__attributesOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $component = $__componentOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__componentOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
                </div>

                <!-- Remember Me -->
                <label class="flex items-center group cursor-pointer ml-1">
                    <input wire:model="form.remember" type="checkbox" name="remember" class="w-5 h-5 rounded-lg bg-black/40 border-white/10 text-midnight-600 focus:ring-offset-midnight-950 focus:ring-midnight-600 transition-all">
                    <span class="ml-3 text-sm text-slate-400 group-hover:text-slate-300 transition-colors">Se souvenir de moi</span>
                </label>

                <!-- Submit Button -->
                <button type="submit" class="w-full bg-midnight-600 hover:bg-midnight-500 active:scale-[0.98] text-white font-semibold py-4 rounded-2xl transition-all duration-200 shadow-xl shadow-midnight-600/20">
                    Se connecter
                </button>
            </form>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('register')): ?>
                <div class="mt-8 text-center border-t border-white/5 pt-8">
                    <p class="text-sm text-slate-500">
                        Pas encore de compte ? 
                        <a href="<?php echo e(route('register')); ?>" class="text-midnight-400 font-medium hover:underline ml-1" wire:navigate>Contactez l'administrateur</a>
                    </p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <!-- Footer Info -->
        <div class="mt-8 flex items-center justify-center space-x-2 text-slate-500 text-xs">
            <i class="ti ti-shield-check"></i>
            <span>Serveur sécurisé & données chiffrées</span>
        </div>
    </div>
</div><?php /**PATH C:\laragon\www\Zelabs\resources\views\livewire/pages/auth/login.blade.php ENDPATH**/ ?>