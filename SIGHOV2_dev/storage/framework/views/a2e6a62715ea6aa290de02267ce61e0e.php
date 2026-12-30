<?php $__env->startSection('contenido'); ?>

<?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('administracion.unidades.unidades-main');

$__html = app('livewire')->mount($__name, $__params, 'lw-34167909-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>

<div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            <?php if(session('evento')): ?>
                let evento = "<?php echo e(session('evento')); ?>";
                if (evento === 'unidadCreada') {
                    Swal.fire({
                        title: "Guardado!",
                        text: "Los datos se han guardado exitosamente.",
                        icon: "success"
                    });
                } else if (evento === 'unidadCancelada') {
                    Swal.fire({
                        title: "Se canceló la operación",
                        text: "Se cancelo el registro",
                        icon: "error"
                    });
                }
            <?php endif; ?>
        });
    </script>
<?php $__env->stopSection(); ?>
    

<?php echo $__env->make('principal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\TIC-HP\SSU\SIGHOV2_dev\resources\views/Administracion/Unidades/index.blade.php ENDPATH**/ ?>