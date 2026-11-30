<div>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('super-admin-only')): ?>
        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('Administracion.dashboard.administracion.usuarios-dashboard');

$__html = app('livewire')->mount($__name, $__params, 'lw-1516840124-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
    <?php endif; ?>
      
    <br>
     
</div>

<!-- Modificar boostrap 5 a 4 -->
<?php /**PATH C:\Users\TIC-HP\SSU\Sighov2_etapa2_nuevo\resources\views/livewire/Administracion/dashboard/dashboard-estadisticas.blade.php ENDPATH**/ ?>