<div>
    <div class=" row d-flex justify-content-between align-items-center pr-4">
        <h4> FARMACIA - <b> LISTA DE RECETAS MÉDICAS</b></h4>
        <div class="d-flex">
            <div class="mr-2">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('habilitar.recetas_medicas')): ?>
                    <?php if (isset($component)) { $__componentOriginal9c23d2621cd1bc4c240085ffb164f70b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9c23d2621cd1bc4c240085ffb164f70b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.reportes-button','data' => ['class' => 'btn btn-primary','wire:click' => 'funcionModalLista','title' => 'HABILITAR']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('reportes-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'btn btn-primary','wire:click' => 'funcionModalLista','title' => 'HABILITAR']); ?>
                        HABILITAR MEDICAMENTOS
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9c23d2621cd1bc4c240085ffb164f70b)): ?>
<?php $attributes = $__attributesOriginal9c23d2621cd1bc4c240085ffb164f70b; ?>
<?php unset($__attributesOriginal9c23d2621cd1bc4c240085ffb164f70b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9c23d2621cd1bc4c240085ffb164f70b)): ?>
<?php $component = $__componentOriginal9c23d2621cd1bc4c240085ffb164f70b; ?>
<?php unset($__componentOriginal9c23d2621cd1bc4c240085ffb164f70b); ?>
<?php endif; ?>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('registrar.recetas_medicas')): ?>
                    <?php if (isset($component)) { $__componentOriginal8be5f430792e886e5793ea4976d1d50c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8be5f430792e886e5793ea4976d1d50c = $attributes; } ?>
<?php $component = App\View\Components\AgregarButton::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('agregar-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\AgregarButton::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'abrirRegistroReceta']); ?>REGISTRO MANUAL <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8be5f430792e886e5793ea4976d1d50c)): ?>
<?php $attributes = $__attributesOriginal8be5f430792e886e5793ea4976d1d50c; ?>
<?php unset($__attributesOriginal8be5f430792e886e5793ea4976d1d50c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8be5f430792e886e5793ea4976d1d50c)): ?>
<?php $component = $__componentOriginal8be5f430792e886e5793ea4976d1d50c; ?>
<?php unset($__componentOriginal8be5f430792e886e5793ea4976d1d50c); ?>
<?php endif; ?>
                <?php endif; ?>
            </div>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('registrar.recetas_medicas')): ?>
                <?php echo $__env->make('livewire.farmacia.farmacia.receta.modalregistrarRecetaManual', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('habilitar.recetas_medicas')): ?>
                <?php echo $__env->make('livewire.farmacia.farmacia.receta.modalHabilitarPersonas', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('ver.recetas_medicas')): ?>
                <?php echo $__env->make('livewire.farmacia.farmacia.receta.modalVerReceta', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>

        </div>
    </div>




    <br>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('farmacia.farmacia.receta.recetas-table');

$__html = app('livewire')->mount($__name, $__params, 'lw-3629140454-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
        </div>
    </div>





</div>

<script>
    document.addEventListener('preguntaEntregarReceta', function() {
        Swal.fire({
            title: '¿Esta seguro de <b>dispensar la receta</b>?',
            text: "La receta será dispensada",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#008f39',
            cancelButtonColor: '#ff0000',
            confirmButtonText: 'Sí, guardar',
            cancelButtonText: 'No, cancelar',
            allowOutsideClick: false,
            allowEscapeKey: false,
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.dispatch('recetaEntregada');
            } else {
                Swal.fire({
                    title: "¡Cancelado!",
                    text: "Se canceló la entrega",
                    icon: "warning",
                    confirmButtonColor: '#008f39',
                });
            }
        });
    });

    document.addEventListener('recetaEntregadaSatisfactoriamente', function() {
        Swal.fire({
            title: "¡Receta dispensada satisfactoriamente!",
            text: "La entrega de la receta se registró correctamente",
            icon: "success",
            confirmButtonColor: '#008f39',
        });
    });

    document.addEventListener('recetaNoEntregada', function() {
        Swal.fire({
            title: "Error inesperado",
            text: "Ocurrió un error durante el registro, verifique e intentelo nuevamente",
            icon: "error",
            showConfirmButton: false
        });
    });

    document.addEventListener('preguntarAnularReceta', event => {
        Swal.fire({
            title: '<b>¿Desea anular la receta?</b>',
            text: "Ingrese el motivo de la anulación:",
            input: "text",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#008f39',
            cancelButtonColor: '#ff0000',
            confirmButtonText: 'Sí, anular',
            cancelButtonText: 'No, cancelar',
            allowOutsideClick: false,
            allowEscapeKey: false,
            preConfirm: async (motivo_texto) => {
                if (!motivo_texto) {
                    Swal.showValidationMessage(`Debe introducir el motivo.`);
                    return false;
                }
                return motivo_texto;
            },
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.dispatch('recetaAnulada', {
                    motivo: result.value
                });
            }
        });
    });

    document.addEventListener('recetaAnuladaSatisfactoriamente', function() {
        Swal.fire({
            title: "¡Receta anulada correctamente!",
            text: "La receta fue anulada",
            icon: "success",
            confirmButtonColor: '#008f39',
        });
    });

    document.addEventListener('recetaNoAnulada', function() {
        Swal.fire({
            title: "Error inesperado",
            text: "Ocurrió un error durante el registro, verifique e intentelo nuevamente",
            icon: "error",
            showConfirmButton: false
        });
    });

    document.addEventListener('sinStockSuficiente', function(event) {
        const medicamentos = event.detail.arraycitoMedicamento || [];
        const sinStock = medicamentos.filter(med => med.existe_stock_suficiente === false);
        let htmlLista =
            '<p class="text-start">Los siguientes medicamentos no cuentan con stock suficiente para realizar la entrega:</p><ul class="text-start" style="text-align: left;">';

        sinStock.forEach(med => {
            htmlLista +=
                `<li><strong>${med.codigo_medicamento}</strong> - ${med.nombre_medicamento}</li>`;
        });

        htmlLista += '</ul>';
        Swal.fire({
            icon: 'warning',
            title: 'Stock Insuficiente',
            html: htmlLista,
            confirmButtonText: 'Entendido',
            confirmButtonColor: '#FF0000',
        });
    });

    window.addEventListener('abrirPopupReceta', event => {
        const id = event.detail.id;
        const url = `/pdf-receta-preview/${id}`;
        // Cerrar el modal ANTES de abrir el popup
        $('#modalRecList').modal('hide');
        // Abrir popup
        window.open(
            url,
            '_blank',
            'width=900,height=700,scrollbars=yes,resizable=yes'
        );

        // Evitar que la pantalla quede oscura
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open');
    });
</script>
<?php /**PATH C:\Users\TIC-HP\SSU\Sighov2_etapa2_nuevo\resources\views/livewire/farmacia/farmacia/receta/receta-main.blade.php ENDPATH**/ ?>