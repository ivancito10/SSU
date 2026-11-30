<?php $__env->startSection('title', __('Page Expired')); ?>
<?php $__env->startSection('code', '419'); ?>
<?php $__env->startSection('message', __('Tu sesión ha expirado. Por favor, vuelve a iniciar sesión.')); ?>

<?php $__env->startSection('content'); ?>
    <div style="text-align: center; padding: 20px;">
        <!-- Botón de redirección al login con estilo inline -->
        <a href="<?php echo e(route('login')); ?>" style="display: inline-block; padding: 12px 25px; background-color: #007bff; color: white; border-radius: 8px; text-decoration: none; font-size: 16px; transition: background-color 0.3s;">
            Ir al Login
        </a>
    </div>

    <!-- Añadir un efecto hover -->
    <style>
        a:hover {
            background-color: #0056b3;
        }
    </style>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('errors::minimal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\TIC-HP\SSU\Sighov2_etapa2_nuevo\resources\views/errors/419.blade.php ENDPATH**/ ?>