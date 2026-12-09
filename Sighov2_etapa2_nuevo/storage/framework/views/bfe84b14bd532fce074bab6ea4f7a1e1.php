<div>
    <div class="input-group pr-4" style="justify-content: space-between">
        <h4 style="color: black">ADMINISTRACIÓN - <b>LISTA DE USUARIOS</b></h4>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('admin.registro_usuario')): ?>
            <!--BOTON PARA AGREGAR NUEVO ESPECIALISTA-->
            <?php if (isset($component)) { $__componentOriginal8be5f430792e886e5793ea4976d1d50c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8be5f430792e886e5793ea4976d1d50c = $attributes; } ?>
<?php $component = App\View\Components\AgregarButton::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('agregar-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\AgregarButton::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'redirectToForm','title' => 'REGISTRAR ESPECIALISTA']); ?>
                REGISTRAR <?php echo $__env->renderComponent(); ?>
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

    <div class="card-body pt-2 pr-0 pl-0">

        <div class="card-body">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('admin.lista_usuarios')): ?>
                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('Administracion.usuarios.usuarios-table');

$__html = app('livewire')->mount($__name, $__params, 'lw-125348632-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('admin.ver_usuario')): ?>
                <!--Modal para ver usuario-->
                <?php echo $__env->make('livewire.Administracion.usuarios.modalVerUsuarios', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('admin.editar_usuario')): ?>
                <!--Modal para editar usuario-->
                <?php echo $__env->make('livewire.Administracion.usuarios.modalEditarUsuarios', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('admin.cambiar_contraseña_usuario')): ?>
                <!--Modal para cambiar contraseña del usuario-->
                <?php echo $__env->make('livewire.Administracion.usuarios.modalCambiarContraseña', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('admin.asignar_rol_usuarios')): ?>
                <!--Modal para asignar roles-->
                <?php echo $__env->make('livewire.Administracion.usuarios.modalAsignarRoles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>

            
            



        </div>
    </div>
    <script>
        document.addEventListener('ContraseñaReseteada', function() {
            Swal.fire({
                title: 'Actualizado!',
                text: "Se Reseteó la contraseña con éxito.",
                icon: 'success'
            });
        });

        document.addEventListener('ContraseñaReseteadaError', function() {
            Swal.fire({
                title: 'Alerta!',
                text: "Se produjo un error no se pudo resetear la contraseña!!!",
                icon: 'error'
            });
        });
        document.addEventListener('AsignacionRolesCorrectamente', function() {
            $('#asignarRoles').modal('hide');
            Swal.fire({
                title: 'Actualizado!',
                text: "Se asignó los roles con éxito",
                icon: 'success'
            });
        });

        document.addEventListener('AsignacionRolesIncorrectamente', function() {
            $('#asignarRoles').modal('hide');
            Swal.fire({
                title: 'Alerta!',
                text: "Se produjo un error al asignar los roles al usuario!!!",
                icon: 'error'
            });
        });

        document.addEventListener('activo', function() {
            Swal.fire({
                title: 'Activo!',
                text: "Se actualizo con éxito.",
                icon: 'success'
            });
        });


        document.addEventListener('inactivo', function() {
            Swal.fire({
                title: 'Inactivo!',
                text: "Se actualizo con éxito.",
                icon: 'error'
            });
        });
    </script>
</div>
<?php /**PATH C:\Users\TIC-HP\SSU\Sighov2_etapa2_nuevo\resources\views/livewire/Administracion/usuarios/usuarios-main.blade.php ENDPATH**/ ?>