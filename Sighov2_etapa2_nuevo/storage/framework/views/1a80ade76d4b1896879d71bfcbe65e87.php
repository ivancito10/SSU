<?php $__env->startSection('contenido'); ?>
<!-- Contenido específico de la vista Index -->

<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('menu.usuarios')): ?>
<?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('administracion.usuarios.usuarios-main');

$__html = app('livewire')->mount($__name, $__params, 'lw-1961901129-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
<?php else: ?>

<p style="color: red;font-size: 25px;"><em><b>No tienes permisos para
            acceder a
            esta sección.</b></em></p>
<?php endif; ?>
<script>
         document.addEventListener('DOMContentLoaded', function() {
            <?php if(session('evento')): ?>
                let evento = "<?php echo e(session('evento')); ?>";
                if (evento === 'UsuarioCreado') {
                        Swal.fire({
                            title: "Guardado!",
                            text: "Los datos se han guardado exitosamente.",
                            icon: "success"
                        });
                } else if (evento === 'UsuarioCreadoCancelado') {
                    Swal.fire({
                        title: "Cancelo el registro!",
                        text: "Se cancelo el registro",
                        icon: "error"

                    });
                }
            <?php endif; ?>
        });
        document.addEventListener('DOMContentLoaded', function() {
            <?php if(session('evento')): ?>
                let evento = "<?php echo e(session('evento')); ?>";
                if (evento === 'UsuarioCreadoError') {
                        Swal.fire({
                            title: "Alerta!",
                            text: "Se produjo un error interno.",
                            icon: "warning"
                        });
                } 
            <?php endif; ?>
        });

        
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('principal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\TIC-HP\SSU\Sighov2_etapa2_nuevo\resources\views/Administracion/Usuarios/index.blade.php ENDPATH**/ ?>