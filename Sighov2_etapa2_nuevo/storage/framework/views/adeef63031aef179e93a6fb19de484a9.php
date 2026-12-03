<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['id', 'labelledby', 'title']) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['id', 'labelledby', 'title']); ?>
<?php foreach (array_filter((['id', 'labelledby', 'title']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>
<div class="accordion" id="<?php echo e($id); ?>">
    <div class="card " style="border-radius:10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);">
        <div class="card-header p-1" style="background-color:#f2f8fd" id="<?php echo e($labelledby); ?>">
            <h2 class="mb-0">
                <button
                    class="btn btn-outline btn-block text-left collapsed d-flex justify-content-between align-items-center"
                    type="button" style="color: #1b5989" data-toggle="collapse"
                    data-target="#<?php echo e($id); ?>Contenido" aria-expanded="false"
                    aria-controls="c<?php echo e($id); ?>Contenido">
                    <strong><?php echo e($title); ?> </strong>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                        class="bi bi-caret-down-fill " viewBox="0 0 16 16">
                        <path
                            d="M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z" />
                    </svg>
                </button>
            </h2>
        </div>
        <div id="<?php echo e($id); ?>Contenido" class="collapse" aria-labelledby="<?php echo e($labelledby); ?>"
            data-parent="#<?php echo e($id); ?>">
            <div class="card-body p-2">
                <?php echo e($slot); ?>

            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\Users\TIC-HP\SSU\Sighov2_etapa2_nuevo\resources\views/components/card-acordion.blade.php ENDPATH**/ ?>