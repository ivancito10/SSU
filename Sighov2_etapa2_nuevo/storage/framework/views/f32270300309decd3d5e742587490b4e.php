<div>
    
    <?php if (isset($component)) { $__componentOriginalcc5e8c63b92add185f2f90bd4b2bea0a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcc5e8c63b92add185f2f90bd4b2bea0a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal-sin-footer-grande','data' => ['id' => 'modalRReceta','labelledby' => 'modalRRecetaLabel','title' => 'AGREGAR RECETA']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('modal-sin-footer-grande'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'modalRReceta','labelledby' => 'modalRRecetaLabel','title' => 'AGREGAR RECETA']); ?>    
        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('farmacia.farmacia.receta.receta-create');

$__html = app('livewire')->mount($__name, $__params, 'lw-1777343621-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
        
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcc5e8c63b92add185f2f90bd4b2bea0a)): ?>
<?php $attributes = $__attributesOriginalcc5e8c63b92add185f2f90bd4b2bea0a; ?>
<?php unset($__attributesOriginalcc5e8c63b92add185f2f90bd4b2bea0a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcc5e8c63b92add185f2f90bd4b2bea0a)): ?>
<?php $component = $__componentOriginalcc5e8c63b92add185f2f90bd4b2bea0a; ?>
<?php unset($__componentOriginalcc5e8c63b92add185f2f90bd4b2bea0a); ?>
<?php endif; ?>
  
</div>

<script>
    window.addEventListener('modal_registrar_receta', event => {
        $('#modalRReceta').modal('show');
    }); 
    window.addEventListener('cerrar_modal_receta', event => {
        $('#modalRReceta').modal('hide');
    });
    
</script><?php /**PATH C:\Users\TIC-HP\SSU\Sighov2_etapa2_nuevo\resources\views/livewire/farmacia/farmacia/receta/modalregistrarRecetaManual.blade.php ENDPATH**/ ?>