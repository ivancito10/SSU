<div>
    <?php if (isset($component)) { $__componentOriginal42f7802344f99fa921e92170309350c5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal42f7802344f99fa921e92170309350c5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal-sin-footer','data' => ['id' => 'verListaMedicamentosInyectables','labelledby' => 'verListaMedicamentosInyectablesLabel','title' => ' LISTADO DE MEDICAMENTOS INYECTABLES']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('modal-sin-footer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'verListaMedicamentosInyectables','labelledby' => 'verListaMedicamentosInyectablesLabel','title' => ' LISTADO DE MEDICAMENTOS INYECTABLES']); ?>

        <div class="row">
            <div class="col-lg-6 col-md-12 col-sm-12 col-12" style="text-align:left;">
                <div class="card cabecera">
                    <b> LISTA DE MEDICAMENTOS</b>
                </div>
            </div>
        </div>
        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('enfermeria.inyectables.select-medicamento-table');

$__html = app('livewire')->mount($__name, $__params, 'lw-1799008802-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
        <br>
        <div class="modal-footer pt-0"
            style="background-color: white; border-top: none !important; border-bottom-left-radius: 1rem; border-bottom-right-radius: 1rem;">
            <?php if (isset($component)) { $__componentOriginal7b5f0de4ab1e8ff51838dc34a4fce561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7b5f0de4ab1e8ff51838dc34a4fce561 = $attributes; } ?>
<?php $component = App\View\Components\CancelButton::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('cancel-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\CancelButton::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['onclick' => 'cerrarModalMedicamentosLista()']); ?> CANCELAR <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7b5f0de4ab1e8ff51838dc34a4fce561)): ?>
<?php $attributes = $__attributesOriginal7b5f0de4ab1e8ff51838dc34a4fce561; ?>
<?php unset($__attributesOriginal7b5f0de4ab1e8ff51838dc34a4fce561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7b5f0de4ab1e8ff51838dc34a4fce561)): ?>
<?php $component = $__componentOriginal7b5f0de4ab1e8ff51838dc34a4fce561; ?>
<?php unset($__componentOriginal7b5f0de4ab1e8ff51838dc34a4fce561); ?>
<?php endif; ?>
        </div>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal42f7802344f99fa921e92170309350c5)): ?>
<?php $attributes = $__attributesOriginal42f7802344f99fa921e92170309350c5; ?>
<?php unset($__attributesOriginal42f7802344f99fa921e92170309350c5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal42f7802344f99fa921e92170309350c5)): ?>
<?php $component = $__componentOriginal42f7802344f99fa921e92170309350c5; ?>
<?php unset($__componentOriginal42f7802344f99fa921e92170309350c5); ?>
<?php endif; ?>
</div>
<script>
    window.addEventListener('modalMedicamentosLista', event => {
        $('#verListaMedicamentosInyectables').modal('show');
    });

    window.addEventListener('cerrarModalMedicamentosLista', event => {
        cerrarModalMedicamentosLista();
    });

    function cerrarModalMedicamentosLista() {
        $('#verListaMedicamentosInyectables').modal('hide');
        $('#verListaMedicamentosInyectables').removeClass('show').css('display', 'none');
        setTimeout(() => {
            if ($('#modalRegistrarInyeccion').hasClass('show')) {
                while ($('.modal-backdrop').length > 1) {
                    $('.modal-backdrop').last().remove();
                }
                $('body').addClass('modal-open');
            } else if ($('.modal.show').length === 0) {
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open').css('padding-right', '');
            }
        }, 150);
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (typeof $ === 'undefined') return;
        $(document).on('hidden.bs.modal', '#verListaMedicamentosInyectables', function () {
            if ($('#modalRegistrarInyeccion').hasClass('show')) {
                while ($('.modal-backdrop').length > 1) {
                    $('.modal-backdrop').last().remove();
                }
                $('body').addClass('modal-open');
            }
        });
    });
</script>
<?php /**PATH C:\Users\TIC-HP\SSU\Sighov2_etapa2_nuevo\resources\views/livewire/enfermeria/inyectables/modalMedicamentosLista.blade.php ENDPATH**/ ?>