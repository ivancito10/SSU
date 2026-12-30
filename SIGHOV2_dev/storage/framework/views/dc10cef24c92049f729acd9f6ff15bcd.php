<!-- Modal de editar de unidades -->
<?php if (isset($component)) { $__componentOriginal293d4768992308b211aef25a674a7dff = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal293d4768992308b211aef25a674a7dff = $attributes; } ?>
<?php $component = App\View\Components\SmallModal::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('small-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\SmallModal::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'modalUnidadEditar','labelledby' => 'modalUnidadEditarLabel','title' => 'MODIFICAR UNIDAD','saveAction' => 'editarUnidad()']); ?>
    <div class="form-group">
        <div class="row mb-3">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <label for="nombreUnid">NOMBRE</label>
                <input wire:model="nombreUnid" class="form-control" name="nombreUnid" id="nombreUnid">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <label for="siglaUnid">SIGLA</label>
                <input wire:model="siglaUnid" class="form-control" name="siglaUnid" id="siglaUnid">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <label for="estadoUnid">ESTADO</label>
                <input wire:model="estadoUnid" class="form-control" name="estadoUnid" id="estadoUnid">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <label for="UnidadDep">UNIDAD DEPENDIENTE</label>
                <input wire:model="UnidadDep" class="form-control" name="UnidadDep" id="UnidadDep"
                    placeholder="Ingrese el nombre de la unidad">
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal293d4768992308b211aef25a674a7dff)): ?>
<?php $attributes = $__attributesOriginal293d4768992308b211aef25a674a7dff; ?>
<?php unset($__attributesOriginal293d4768992308b211aef25a674a7dff); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal293d4768992308b211aef25a674a7dff)): ?>
<?php $component = $__componentOriginal293d4768992308b211aef25a674a7dff; ?>
<?php unset($__componentOriginal293d4768992308b211aef25a674a7dff); ?>
<?php endif; ?>


<script>
    window.addEventListener('abrirModalEditar', event => {
        $('#modalUnidadEditar').modal('show');
    });

    function editarUnidad() {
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
                Livewire.dispatch('actualizarUnidad');
                $('#modalUnidadEditar').modal('hide');
            } else {
                Swal.fire({
                    title: "No se guardaron los cambios",
                    text: "Se canceló el registro",
                    icon: "error"
                });
                $('#modalUnidadEditar').modal('hide');
            }
        });

        function UnidadModificada() {
            Swal.fire({
                title: "Guardado!",
                text: "Se registro correctamente",
                icon: "success"

            });
        }

        function UnidadCancelada() {
            Swal.fire({
                title: "Datos Incorrectos",
                text: "Se cancelo el registro",
                icon: "error"

            });
        }

        function sinNombre() {
            Swal.fire({
                title: "Introduzca el nombre de la zona",
                text: "Se cancelo el registro",
                icon: "error"

            });
        }


        document.addEventListener('unidadActualizada', function() {
            UnidadModificada();
        });
        document.addEventListener('unidadNoActualizada', function() {
            UnidadCancelada();
        });
        document.addEventListener('datoIncompleto', function() {
            sinNombre();
        });
    }
</script>
<?php /**PATH C:\Users\TIC-HP\SSU\SIGHOV2_dev\resources\views/livewire/Administracion/unidades/modalEditarUnidades.blade.php ENDPATH**/ ?>