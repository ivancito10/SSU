<?php if (isset($component)) { $__componentOriginalf8a660562a4701f25876a49df468f680 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8a660562a4701f25876a49df468f680 = $attributes; } ?>
<?php $component = App\View\Components\BigComponent::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('big-component'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\BigComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'editarContraseñaModal','labelledby' => 'editarContraseñaModalLabel','title' => ' CAMBIAR CONTRASEÑA ','saveAction' => '']); ?>
    
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8a660562a4701f25876a49df468f680)): ?>
<?php $attributes = $__attributesOriginalf8a660562a4701f25876a49df468f680; ?>
<?php unset($__attributesOriginalf8a660562a4701f25876a49df468f680); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8a660562a4701f25876a49df468f680)): ?>
<?php $component = $__componentOriginalf8a660562a4701f25876a49df468f680; ?>
<?php unset($__componentOriginalf8a660562a4701f25876a49df468f680); ?>
<?php endif; ?>

<script>
    window.addEventListener('modalCambiarContraseña', event => {
        Swal.fire({
            title: '¿Resetear contraseña?',
            text: "Se generará una nueva contraseña para el usuarioSeleccionado!!!",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, generar',
            cancelButtonText: 'No, cancelar',
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.dispatch('resetear');
            } else {
                Swal.fire({
                    title: "Cancelado!",
                    text: "Se canceló el registro",
                    icon: "error"
                });
            }
        });
        // $('#editarContraseñaModal').modal('show');
    });
</script><?php /**PATH C:\Users\TIC-HP\SSU\Sighov2_etapa2_nuevo\resources\views/livewire/Administracion/usuarios/modalCambiarContraseña.blade.php ENDPATH**/ ?>