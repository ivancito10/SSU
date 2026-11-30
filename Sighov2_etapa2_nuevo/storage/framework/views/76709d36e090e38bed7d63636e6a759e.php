<div>
    <link href="https://cdn.jsdelivr.net/npm/choices.js@11.1.0/public/assets/styles/choices.min.css" rel="stylesheet">
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

    <div class="card-borde p-2">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12 text-right">
                <p style="color:#2471a3" class="h5">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-pencil-square" viewBox="0 0 16 16">
                        <path
                            d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z" />
                        <path fill-rule="evenodd"
                            d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z" />
                    </svg>
                    <em class="ml-2"><b> Seleccione y complete los siguientes campos: </b></em>
                    <span style="color:#cb4335;"><b>*</b></span>
                </p>
            </div>
        </div>

        <div class="row p-2">
            <div class="col-lg-3 col-md-12 col-sm-12 col-12">
                <strong>SELECCIONAR PACIENTE:<b style="color:#cb4335;">*</b></strong>
                <?php if (isset($component)) { $__componentOriginal48798eeb3b62af8f105be4e467113f98 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal48798eeb3b62af8f105be4e467113f98 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.buscar-button-tres','data' => ['wire:click' => 'botonModalPersona','style' => 'margin-top:8px;']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('buscar-button-tres'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'botonModalPersona','style' => 'margin-top:8px;']); ?> BUSCAR
                    PACIENTE <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal48798eeb3b62af8f105be4e467113f98)): ?>
<?php $attributes = $__attributesOriginal48798eeb3b62af8f105be4e467113f98; ?>
<?php unset($__attributesOriginal48798eeb3b62af8f105be4e467113f98); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal48798eeb3b62af8f105be4e467113f98)): ?>
<?php $component = $__componentOriginal48798eeb3b62af8f105be4e467113f98; ?>
<?php unset($__componentOriginal48798eeb3b62af8f105be4e467113f98); ?>
<?php endif; ?>
            </div>


            <div class="col-lg-4 col-md-12 col-sm-12 col-12">
                <label for="paciente"> NOMBRE COMPLETO DEL PACIENTE:</label>
                <input type="text" class="form-control <?php $__errorArgs = ['paciente'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> input-comun"
                    placeholder=" Nombre completo " name="paciente" id="paciente" wire:model=paciente disabled>
                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['paciente'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="text-danger">
                        <b>Este campo es obligatorio</b>
                    </div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->

            </div>
            <div class="col-lg-2 col-md-12 col-sm-12 col-12">
                <label for="matricula"> MATRÍCULA:</label>
                <input type="text" class="form-control <?php $__errorArgs = ['matricula'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> input-comun"
                    placeholder="Matrícula" name="matricula" id="matricula" wire:model=matricula disabled>
                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['matricula'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="text-danger">
                        <b>Este campo es obligatorio</b>
                    </div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 col-12" style="text-align:left;">
                <label for="nro_receta_anterior"> NRO. RECETA ANTERIOR: <b style="color:#cb4335;">*</b></label>
                <input type="number"
                    class="form-control <?php $__errorArgs = ['nro_receta_anterior'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> input-comun"
                    placeholder=" Ingrese nro. receta anterior " name="nro_receta_anterior" id="nro_receta_anterior"
                    wire:model=nro_receta_anterior>
                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['nro_receta_anterior'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="text-danger">
                        <b>Este campo es obligatorio</b>
                    </div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
            </div>

        </div>

        <div class="row">
            <div class="col-lg-6 col-md-12 col-sm-12 col-12" wire:ignore>
                <label for="id_especialista"> MÉDICO SOLICITANTE: <b style="color:#cb4335;">*</b></label>

                <select id="id_especialista" class="form-control <?php $__errorArgs = ['id_especialista'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                    title="Selecciona una médico" wire:model="id_especialista" style="text-align:left;">
                    <option value="" selected>Selecciona un médico...</option>
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $datos_medico; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $medico): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($medico['id']); ?>" data-custom-properties="">
                            <?php echo e($medico['persona_especialista']['p_apellido']); ?>

                            <?php echo e($medico['persona_especialista']['s_apellido']); ?>

                            <?php echo e($medico['persona_especialista']['nombres']); ?>

                            -
                            [ <?php echo e($medico['especialidad_especialista']['especialidad']); ?> ]
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->

                </select>
                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['id_especialista'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="text-danger">
                        <b>Este campo es obligatorio</b>
                    </div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->

            </div>
            <div class="col-lg-3 col-md-12 col-sm-12 col-12" style="text-align:left;">
                <label for="tipo_atencion"> TIPO ATENCIÓN: <b style="color:#cb4335;">*</b></label>
                <select id="tipo_atencion" class="form-control <?php $__errorArgs = ['id_tipo_atencion'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                    title="Selecciona una opción..." style="border-radius:8px;" wire:model.live="id_tipo_atencion">
                    <option value="" selected>Selecciona un tipo de atención...</option>
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $tipo_atencion; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tipo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($tipo['id']); ?>"> <?php echo e($tipo['nombre']); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->

                </select>
                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['id_tipo_atencion'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="text-danger">
                        <b>Este campo es obligatorio</b>
                    </div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 col-12" style="text-align:left;">
                <label for="fecha_emision"> FECHA DE EMISIÓN: <b style="color:#cb4335;">*</b></label>
                <input type="date" class="form-control <?php $__errorArgs = ['fecha_emision'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> input-comun"
                    placeholder=" Ingrese fecha emision " name="fecha_emision" id="fecha_emision"
                    wire:model=fecha_emision max="<?php echo e($fecha_maxima); ?>">
                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['fecha_emision'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="text-danger">
                        <b>Este campo es obligatorio</b>
                    </div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
            </div>
        </div>


        <div class="row" <?php if(!in_array((int) $id_tipo_atencion, [5, 6])): ?> style="display:none;" <?php endif; ?>>
            <div class="col-lg-12 col-md-12 col-sm-12 col-12" wire:ignore>
                <label for="obser-quirofano" style="display: block; text-align: left;">
                    OBSERVACIÓN DE QUIRÓFANO:
                    <span style="color:#cb4335;"><b>*</b></span>
                </label>

                <div id="quill-observacion" style="height: 120px;">
                </div>
            </div>
        </div>

        <input type="hidden" wire:model="observacion_quirofano" id="observacion_quirofano">

    </div>
    <br>
    <div class="card-comun p-2">
        <div class="row">
            <div class="col-lg-6 col-md-12 col-sm-12 col-12" style="text-align:left;">
                <div class="card cabecera p-1">
                    <b> AGREGAR MEDICAMENTOS</b>
                </div>
            </div>
        </div>

        <div class="row p-2">
            <div class="col-lg-6 col-md-12 col-sm-12 col-12" style="text-align:left;" wire:ignore>
                <label for="id_medicamento"> MEDICAMENTO: <b style="color:#cb4335;">*</b></label>

                <select id="id_medicamento" class="form-control" title="Selecciona un medicamento"
                    style="text-align:left;" wire:model="id_medicamento" wire:change="stockActualMed">
                    <option value="" disabled selected>Selecciona una opción...</option>
                    <!--[if BLOCK]><![endif]--><?php $__empty_1 = true; $__currentLoopData = $medicamentos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $med): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <option value="<?php echo e($med['id']); ?>" data-custom-properties='<?php echo json_encode([
                            'virtualDisabled' => $med['stock_actual'] == 0, // <- nuestra “restricción”
                            'stock' => $med['stock_actual'], ]) ?>'>
                            <?php echo e($med['codigo_medicamento']); ?> - <?php echo e($med['nombre']); ?>

                            - [<?php echo e($med['concentracion']); ?>] [<?php echo e($med['forma_farmaceutica']); ?>]
                            <?php echo e($med['stock_actual'] == 0 ? ' ⚠️(sin stock)' : ''); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <option disabled selected>No hay medicamentos disponibles</option>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                </select>
            </div>
            <div class="col-lg-2 col-md-6 col-sm-12 col-12" style="text-align:left;">
                <label for="stock_actual"> STOCK FARMACIA: <b style="color:#cb4335;">*</b></label>
                <input type="number" class="form-control <?php $__errorArgs = ['stock_actual'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> input-comun"
                    placeholder=" Stock " name="stock_actual" id="stock_actual" wire:model=stock_actual disabled>
            </div>
            <div class="col-lg-2 col-md-6 col-sm-12 col-12" style="text-align:left;">
                <label for="cantidad"> CANTIDAD: <b style="color:#cb4335;">*</b></label>
                <input type="number" class="form-control <?php $__errorArgs = ['cantidad'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> input-comun"
                    placeholder=" Ingrese cantidad " name="cantidad" id="cantidad" wire:model=cantidad>
            </div>
            <div class="col-lg-2 col-md-12 col-sm-12 col-12" style="text-align:right;">
                <br>
                <?php if (isset($component)) { $__componentOriginal8be5f430792e886e5793ea4976d1d50c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8be5f430792e886e5793ea4976d1d50c = $attributes; } ?>
<?php $component = App\View\Components\AgregarButton::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('agregar-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\AgregarButton::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'agregarMedicamento']); ?> Agregar <?php echo $__env->renderComponent(); ?>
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

            <div wire:loading wire:target="agregarMedicamento"> <?php if (isset($component)) { $__componentOriginal4ecd79f71a8361a29327da669d3faedc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4ecd79f71a8361a29327da669d3faedc = $attributes; } ?>
<?php $component = App\View\Components\CargandoDos::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('cargando-dos'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\CargandoDos::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4ecd79f71a8361a29327da669d3faedc)): ?>
<?php $attributes = $__attributesOriginal4ecd79f71a8361a29327da669d3faedc; ?>
<?php unset($__attributesOriginal4ecd79f71a8361a29327da669d3faedc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4ecd79f71a8361a29327da669d3faedc)): ?>
<?php $component = $__componentOriginal4ecd79f71a8361a29327da669d3faedc; ?>
<?php unset($__componentOriginal4ecd79f71a8361a29327da669d3faedc); ?>
<?php endif; ?></div>
        </div>


        <div style="max-height: 500px; overflow-y: auto;">
            <table class="table table-bordered">
                <thead style="background-color: #1f618d; color:white; text-align:center;">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">CÓDIGO</th>
                        <th scope="col">MEDICAMENTO</th>
                        <th scope="col">CANTIDAD</th>
                        <!-- <th scope="col">DÍAS DE VALIDEZ</th> -->
                        <th scope="col">FORMA FARMACÉUTICA</th>
                        <th scope="col">OPCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $medicamentosSeleccionados; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td style="text-align:center;"> <b><?php echo e($loop->iteration); ?>. </b></td>
                            <td style="text-align:center;"><?php echo e($item['codigo']); ?></td>
                            <td><?php echo e($item['medicamento']); ?></td>
                            <td style="text-align:center;"><?php echo e($item['cantidad']); ?></td>
                            <td><?php echo e($item['forma_farmaceutica']); ?></td>
                            <td style="text-align:center;">
                                <?php if (isset($component)) { $__componentOriginal5b0227c7f70bd0cddd7837fef9ea647d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b0227c7f70bd0cddd7837fef9ea647d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.eliminar-button','data' => ['wire:click' => 'eliminarReceta('.e($i).')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('eliminar-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'eliminarReceta('.e($i).')']); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5b0227c7f70bd0cddd7837fef9ea647d)): ?>
<?php $attributes = $__attributesOriginal5b0227c7f70bd0cddd7837fef9ea647d; ?>
<?php unset($__attributesOriginal5b0227c7f70bd0cddd7837fef9ea647d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5b0227c7f70bd0cddd7837fef9ea647d)): ?>
<?php $component = $__componentOriginal5b0227c7f70bd0cddd7837fef9ea647d; ?>
<?php unset($__componentOriginal5b0227c7f70bd0cddd7837fef9ea647d); ?>
<?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                </tbody>
            </table>
        </div>
    </div>
    <br>
    <br>

    <div class="modal-footer" style="border: none; background-color: white;">


        <?php if (isset($component)) { $__componentOriginal7b5f0de4ab1e8ff51838dc34a4fce561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7b5f0de4ab1e8ff51838dc34a4fce561 = $attributes; } ?>
<?php $component = App\View\Components\CancelButton::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('cancel-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\CancelButton::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['onclick' => 'cerrarModalReceta()']); ?> CANCELAR <?php echo $__env->renderComponent(); ?>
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
<?php $component->withAttributes(['onclick' => 'guardarRecetaManual()']); ?>GUARDAR <?php echo $__env->renderComponent(); ?>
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
    <?php echo $__env->make('livewire.farmacia.farmacia.receta.modalPersonasLista', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>


    <style>
        /* Aumentar la altura del select2 (vista cerrada) */
        .select2-container .select2-selection--single {
            height: 45px !important;
            /*   Ajusta aquí */
            display: flex;
            align-items: center;
            padding-left: 8px;
            font-size: 15px;
            border-radius: 8px;
        }

        /* Aumentar altura del texto dentro */
        .select2-container .select2-selection__rendered {
            line-height: 45px !important;
            /*   igual que height */
        }

        /* Aumentar altura del ícono flecha */
        .select2-container .select2-selection__arrow {
            height: 45px !important;
        }

        .choices__inner {
            width: 100% !important;
            /* Asegurarse que ocupe todo el ancho disponible */
            border: 1px solid #ced4da;
            /* Borde similar a Bootstrap */
            border-radius: 0.375rem;
            /* Bordes redondeados como Bootstrap */
            padding: 0.375rem 0.75rem;
            /* Padding similar a los formularios de Bootstrap */
            font-size: 1rem;
            /* Tamaño de fuente igual al de los formularios de Bootstrap */
        }

        .choices__list {
            max-height: 300px;
            overflow-y: auto;
            width: 100% !important;
        }

        .choices__item {
            writing-mode: unset !important;
            transform: unset !important;
            white-space: normal !important;
            text-align: left;
        }

        .choices__list .choices__item[aria-disabled="true"] {
            display: list-item !important;
            opacity: 0.5;
            /* para diferenciarlo */
            pointer-events: none;
        }

        #obser-quirofano .ql-editor {
            min-height: 120px;
        }
    </style>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<!-- Choices.js -->
<script src="https://cdn.jsdelivr.net/npm/choices.js@11.1.0/public/assets/scripts/choices.min.js"></script>


<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

<script>
    let quillInstance = null;
    const defaultListContent = '<ol><li><br></li></ol>';

    function cerrarModalReceta() {
        $('#modalRReceta').modal('hide');
    }

    const initializeQuill = (targetId) => {

        const container = document.querySelector(targetId);

        if (!container) return;

        if (quillInstance) {

            quillInstance.root.innerHTML = defaultListContent;

            document.getElementById('observacion_quirofano').value =
                defaultListContent;

            return;
        }


        quillInstance = new Quill(targetId, {

            theme: 'snow',

            placeholder: 'Introduzca la observación',

            modules: {

                toolbar: [

                    [{
                            'list': 'ordered'
                        },
                        {
                            'list': 'bullet'
                        }
                    ],

                    [
                        'bold',
                        'italic',
                        'underline'
                    ],

                    [
                        'clean'
                    ]

                ]

            }

        });

        quillInstance.root.innerHTML = defaultListContent;

        document.getElementById('observacion_quirofano').value =
            defaultListContent;

        quillInstance.on('text-change', function() {

            document.getElementById('observacion_quirofano').value =
                quillInstance.root.innerHTML;

        });

    };

    document.addEventListener('DOMContentLoaded', function() {

        const selectMedicamento = document.getElementById('id_medicamento');
        const selectMedSoli = document.getElementById('id_especialista');

        const medicamentoSelect = new Choices(selectMedicamento, {
            searchEnabled: true,
            itemSelectText: 'Presiona para seleccionar',
            shouldSort: false,
            searchResultLimit: 8, // <-- muestra hasta 10 resultados al buscar
            renderChoiceLimit: 10 // <-- limita cuántas opciones renderiza en el dropdown
        });

        const MedSolicSelect = new Choices(selectMedSoli, {
            searchEnabled: true,
            itemSelectText: 'Presiona para seleccionar',
            shouldSort: false
        });

        window.addEventListener('medicamentoRegistrado', () => {
            medicamentoSelect.removeActiveItems();
            Swal.fire({
                title: 'Medicamento Registrado!',
                text: 'El medicamento se registró exitosamente',
                icon: 'success',
                showConfirmButton: false,
                timer: 1000,
            });
        });

        window.addEventListener('recetaCreada', () => {
            $('#registroManual').modal('hide');
            MedSolicSelect.removeActiveItems();
            //limpiar quill
            if (quillInstance) {
                quillInstance.root.innerHTML = defaultListContent;
                document.getElementById('observacion_quirofano').value = defaultListContent;
            }

            Swal.fire({
                title: 'Receta Registrada!',
                text: 'La receta se registro correctamente',
                icon: 'success'
            });
        });

        window.addEventListener('limpiarSelectEspecialista', () => {
            MedSolicSelect.removeActiveItems();
            if (quillInstance) {
                quillInstance.root.innerHTML = defaultListContent;
                document.getElementById('observacion_quirofano').value = defaultListContent;
            }
        });

        initializeQuill('#quill-observacion');
    });

    function guardarRecetaManual() {
        Swal.fire({
            title: '¿Guardar Receta?',
            text: "Se registrarán las recetas y datos agregados.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, guardar',
            cancelButtonText: 'No, cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // document.getElementById('cargando_receta').style.display = 'block';
                // Aquí tomamos el contenido del Quill
                const contenidoQuill = quillInstance.root.innerHTML;
                //Y lo enviamos como parámetro al evento Livewire
                Livewire.dispatch('funcionGuardarRecetaManual', {
                    observacion_quirofano: contenidoQuill
                });
            }
        });
    }

    window.addEventListener('personaSeleccionada', function(event) {
        const nombre = event.detail.nombrePaciente;

        Swal.fire({
            title: "¡Seleccionado!",
            html: `El/La paciente <b>${nombre}</b> fue seleccionado exitosamente.`,
            icon: "success",
            showConfirmButton: false,
            timer: 1000,
        });
    });


    document.addEventListener('personaNoAsegurada', function(event) {
        Swal.fire({
            title: "Persona no asegurada",
            text: `La persona no cuenta con registros de afiliación.`,
            icon: "warning",
        });
    });

    document.addEventListener('medicamentoYaRegistrado', function() {
        Swal.fire({
            title: 'Medicamento Duplicado!',
            text: 'El medicamento ya se registro anteriormente',
            icon: 'warning'
        });
    })

    document.addEventListener('stockInsuficiente', function() {
        Swal.fire({
            title: 'Stock Insuficiente',
            text: 'No hay suficiente stock para completar la solicitud',
            icon: 'warning',
            showConfirmButton: false,
            timer: 1000,
        });
    });
</script>
<?php /**PATH C:\Users\TIC-HP\SSU\Sighov2_etapa2_nuevo\resources\views/livewire/farmacia/farmacia/receta/receta-create.blade.php ENDPATH**/ ?>