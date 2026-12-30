<?php $__env->startSection('contenido'); ?>
    <!-- Contenido específico de la vista Index -->
     <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('Administracion.actualizacion-datos.actualizar-datos-main');

$__html = app('livewire')->mount($__name, $__params, 'lw-998350015-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('principal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\TIC-HP\SSU\SIGHOV2_dev\resources\views/Administracion/ActualizacionDatos/index.blade.php ENDPATH**/ ?>