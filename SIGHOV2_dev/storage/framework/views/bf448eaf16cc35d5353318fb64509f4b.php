<div>
    <div class="card">
        <div class="card-header" style="background-color: #154360">
            <h7 style="font-family: Verdana, sans-serif; text-align: left; color: white;">DATOS DE LA NUEVA UNIDAD</h7>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                    <label for="nombre">NOMBRE</label>
                    <input wire:model="nombre" class="form-control" name="nombre" id="nombre"
                        placeholder="Ingrese el nombre de la unidad"  oninput="this.value = this.value.toUpperCase()">
                </div>

                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                    <label for="sigla">SIGLA</label>
                    <input wire:model="sigla" class="form-control" name="sigla" id="sigla"
                        placeholder="Ingrese la sigla de la unidad" oninput="this.value = this.value.toUpperCase()">
                </div>
            </div>

            <div class="row mb-3">

                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                    <label for="estado">ESTADO</label>
                    <select wire:model="estado" name="estado" id="estado" class="form-control" style="width: 100%;" tabindex="-1">
                        <option value=1 selected>Activo</option>
                        <option value=0>Inactivo</option>
                    </select>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                    <label for="unidDependiente">UNIDAD DEPENDIENTE</label>
                    <select wire:model="unidDependiente" wire:change="obtenerUnidades" name="unidDependiente" id="unidDependiente"
                        class="form-control" style="width: 100%;" tabindex="-1">
                        <option selected="selected">Selecciona la Unidad Dependiente</option>
                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $unidades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $unidad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($unidad->id); ?>"><?php echo e($unidad->nombre); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                    </select>
                </div>
            </div>

        </div>
    </div>
    <div class="modal-footer">
        <?php if (isset($component)) { $__componentOriginal7b5f0de4ab1e8ff51838dc34a4fce561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7b5f0de4ab1e8ff51838dc34a4fce561 = $attributes; } ?>
<?php $component = App\View\Components\CancelButton::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('cancel-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\CancelButton::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'cancelarUnidad']); ?>CANCELAR <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7b5f0de4ab1e8ff51838dc34a4fce561)): ?>
<?php $attributes = $__attributesOriginal7b5f0de4ab1e8ff51838dc34a4fce561; ?>
<?php unset($__attributesOriginal7b5f0de4ab1e8ff51838dc34a4fce561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7b5f0de4ab1e8ff51838dc34a4fce561)): ?>
<?php $component = $__componentOriginal7b5f0de4ab1e8ff51838dc34a4fce561; ?>
<?php unset($__componentOriginal7b5f0de4ab1e8ff51838dc34a4fce561); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginalb1eaf827f14048632d2add4ad2fec7b6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb1eaf827f14048632d2add4ad2fec7b6 = $attributes; } ?>
<?php $component = App\View\Components\SaveButton::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('save-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\SaveButton::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['onclick' => 'registrarUnidad()']); ?>GUARDAR <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb1eaf827f14048632d2add4ad2fec7b6)): ?>
<?php $attributes = $__attributesOriginalb1eaf827f14048632d2add4ad2fec7b6; ?>
<?php unset($__attributesOriginalb1eaf827f14048632d2add4ad2fec7b6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb1eaf827f14048632d2add4ad2fec7b6)): ?>
<?php $component = $__componentOriginalb1eaf827f14048632d2add4ad2fec7b6; ?>
<?php unset($__componentOriginalb1eaf827f14048632d2add4ad2fec7b6); ?>
<?php endif; ?>
    </div>

    <script>
        function registrarUnidad() {
            Swal.fire({
                title: '¿Guardar registro?',
                text: "Se registrarán los datos ingresados.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, guardar',
                cancelButtonText: 'No, cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.dispatch('crearNuevaUnidad');
                } else {
                    Livewire.dispatch('cancelarUnidad');
                }
            });
        }

        /*
        function guardarUnidad() {
            Swal.fire({
                title: "Guardado!",
                text: "Se registro correctamente",
                icon: "success"
            });
        }

        function cancelarUnidad() {
            Swal.fire({
                title: "Se canceló la operación",
                text: "Se cancelo el registro",
                icon: "error"
            });
        }
        */

        // Listeners de eventos de Livewire
        document.addEventListener('unidadCreada', function() {
            Swal.fire({
                    title: "Guardado!",
                    text: "Se registro correctamente.",
                    icon: "success"
                });
        });
        document.addEventListener('unidadCancelada', function() {
            //cancelarUnidad();
        });
    </script>

</div>
<?php /**PATH C:\Users\TIC-HP\SSU\SIGHOV2_dev\resources\views/livewire/Administracion/unidades/unidades-register.blade.php ENDPATH**/ ?>