<div>
    <div class="card">
        <div class="card-header">
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-lg-4">
                        <?php if (isset($component)) { $__componentOriginal8be5f430792e886e5793ea4976d1d50c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8be5f430792e886e5793ea4976d1d50c = $attributes; } ?>
<?php $component = App\View\Components\AgregarButton::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('agregar-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\AgregarButton::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'redirectToForm']); ?>AGREGAR <?php echo $__env->renderComponent(); ?>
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
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header" style="background-color:#154360">
            <h6 style="font-family: Verdana, sans-serif ; text-align: left; color:white">UNIDADES</h6>
        </div>
        <div class="card-body">
            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('Administracion.Unidades.unidades-table');

$__html = app('livewire')->mount($__name, $__params, 'lw-3861747213-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
        </div>
    </div>
    <!-- Inclusion del modal para editar zonas -->
    <?php echo $__env->make('livewire.Administracion.unidades.modalEditarUnidades', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</div>
<script>
        document.addEventListener('unidadEliminada', function() {
            Swal.fire({
                title: 'Unidad eliminada!',
                text: 'La unidad se a eliminado con exito!',
                icon: 'success'
            });
        });
        document.addEventListener('confirmarEliminarDato', function() {
            Swal.fire({
            title: '¿Guardar cambios?',
            text: "Se registrarán los datos ingresados.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, guardar',
            cancelButtonText: 'No, cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.dispatch('eliminarUnidad');
                }
            });
        });
    </script><?php /**PATH C:\Users\TIC-HP\SSU\SIGHOV2_dev\resources\views/livewire/Administracion/unidades/unidades-main.blade.php ENDPATH**/ ?>