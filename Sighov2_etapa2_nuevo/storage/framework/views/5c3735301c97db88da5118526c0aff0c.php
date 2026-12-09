<?php if (isset($component)) { $__componentOriginalf8a660562a4701f25876a49df468f680 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8a660562a4701f25876a49df468f680 = $attributes; } ?>
<?php $component = App\View\Components\BigComponent::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('big-component'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\BigComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'asignarRoles','labelledby' => 'asignarRolesLabel','title' => ' ASIGNAR ROLES ','saveAction' => 'saveAsignarroles()']); ?>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <p style="background-color:ORANGE ; color:white; text-align:center;"> <b>DATOS USUARIO</b>
                            </p>
                        </div>
                        <div class="col-lg-6">

                            <label for="name">Nombre Usuario:</label>
                            <input type="text" class="form-control" disabled wire:model="name">
                        </div>
                        <div class="col-lg-6">
                            <label for="email">Email:</label>
                            <input type="text" class="form-control" disabled wire:model="email">
                        </div>
                        <div class="col-lg-6">
                            <label for="fecha_registro">Fecha Registro:</label>
                            <input type="text" class="form-control" disabled wire:model="fecha_registro">
                        </div>
                        <div class="col-lg-6">
                            <label for="usuario">Usuario Registro:</label>
                            <input type="text" class="form-control" disabled wire:model="usuario">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card" style="max-height: 800px; overflow-y: auto;">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <p style="background-color:green ; color:white; text-align:center;"> <b>SELECCIONAR LOS
                                    ROLES</b>
                            </p>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-info">
                            <p><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-pencil-square" viewBox="0 0 16 16">
                                    <path
                                        d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z" />
                                    <path fill-rule="evenodd"
                                        d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z" />
                                </svg> <em>Seleccione los roles para asignar.</em></p>
                        </div>
                        <div class="col-lg-12">
                            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $this->lista_roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div>
                                <label>
                                    <input type="checkbox" name="roles[]" value="<?php echo e($role->name); ?>"
                                        wire:model="roles_asignados" <?php if($this->roles_asignados->contains($role->name)): ?>
                                    checked <?php endif; ?> >
                                    <?php echo e($role->name); ?>

                                </label>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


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

    function saveAsignarroles() {
        Swal.fire({
            title: '¿Asignar Roles?',
            text: "Se asignarán los roles seleccionados",
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, asignar',
            cancelButtonText: 'No, cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.dispatch('asignarRoles');
            } else {
                Swal.fire({
                    title: "Cancelado!",
                    text: "Se canceló la asignación",
                    icon: "error"
                });
            }
        });
    }
    window.addEventListener('modalAsignarrol', event => {

        $('#asignarRoles').modal('show');
    });
</script><?php /**PATH C:\Users\TIC-HP\SSU\Sighov2_etapa2_nuevo\resources\views/livewire/Administracion/usuarios/modalAsignarRoles.blade.php ENDPATH**/ ?>