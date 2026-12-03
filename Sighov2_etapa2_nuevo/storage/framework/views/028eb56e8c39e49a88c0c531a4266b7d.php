<div>
    <div class="row">
        <div class="col-lg-10 col-md-12 col-sm-12 col-xs-12">
            <h4> FARMACIA - <b> SOLICITUD A ALMACEN DE MEDICAMENTOS</b></h5>
        </div>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('registrar.solicitud_almacen')): ?>
            <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 text-end">
                <?php if (isset($component)) { $__componentOriginal8be5f430792e886e5793ea4976d1d50c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8be5f430792e886e5793ea4976d1d50c = $attributes; } ?>
<?php $component = App\View\Components\AgregarButton::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('agregar-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\AgregarButton::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'redirigirRegistrarSolicitudAlmancen']); ?>REGISTRAR <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8be5f430792e886e5793ea4976d1d50c)): ?>
<?php $attributes = $__attributesOriginal8be5f430792e886e5793ea4976d1d50c; ?>
<?php unset($__attributesOriginal8be5f430792e886e5793ea4976d1d50c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8be5f430792e886e5793ea4976d1d50c)): ?>
<?php $component = $__componentOriginal8be5f430792e886e5793ea4976d1d50c; ?>
<?php unset($__componentOriginal8be5f430792e886e5793ea4976d1d50c); ?>
<?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    <br>
    <div class="row">
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('lista.solicitud_almacen')): ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('farmacia.farmacia.solicitudes-almacen.solicitudes-almacen-table');

$__html = app('livewire')->mount($__name, $__params, 'lw-1069194181-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
            </div>
        <?php endif; ?>
    </div>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('ver.solicitud_almacen')): ?>
        <?php echo $__env->make('livewire.farmacia.farmacia.solicitudes-almacen.modalVerSolcitudesAlmacen', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('pdf.solicitud_almacen')): ?>
        <?php echo $__env->make('livewire.farmacia.farmacia.solicitudes-almacen.modalVerPdfSolicitud', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>

</div>



<script>
    document.addEventListener('alerta_anular_solicitud', function() {
        Swal.fire({
            title: '¿Rechazar la solicitud?',
            text: "Se rechazará la solicitud seleccionada.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, rechazar',
            cancelButtonText: 'No, cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Si el usuario confirma, pedir el motivo
                Swal.fire({
                    title: ' Motivo de rechazo',
                    icon: 'question',
                    text: 'Describa el motivo del rechazo de la solicitud:',
                    input: 'text',
                    inputAttributes: {
                        autocapitalize: 'on'
                    },
                    showCancelButton: true,
                    confirmButtonText: 'Guardar',
                    confirmButtonColor: '#27ae60',
                    cancelButtonColor: '#c0392b',
                    cancelButtonText: 'Cancelar',
                    showLoaderOnConfirm: true,
                    preConfirm: async (motivo_texto) => {
                        if (!motivo_texto) {
                            Swal.showValidationMessage(
                                'Introduzca el motivo del rechazo de la solicitud, por favor.'
                            );
                            return false;
                        }
                        return motivo_texto;
                    },
                    allowOutsideClick: () => !Swal.isLoading()
                }).then((motivoResult) => {
                    if (motivoResult.isConfirmed) {
                        // Aquí se despacha la acción con el motivo
                        Livewire.dispatch('guardar_anular_solicitud', [motivoResult.value]);
                    }
                });
            } else {
                Swal.fire({
                    title: 'Cancelado!',
                    text: 'Usted canceló el registro.',
                    icon: 'error'
                });
            }
        });

    });


    document.addEventListener('rechazo_guardado', function() {
        Swal.fire({
            title: 'Guardado!',
            text: "La solicitud de medicamento fue rechazada con éxito",
            icon: 'success'
        });
    });
</script>
<?php /**PATH C:\Users\TIC-HP\SSU\Sighov2_etapa2_nuevo\resources\views/livewire/farmacia/farmacia/solicitudes-almacen/solicitudes-almacen-main.blade.php ENDPATH**/ ?>