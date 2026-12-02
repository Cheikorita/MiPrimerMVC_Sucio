<?php $__env->startSection('titulo', 'Horario'); ?>

<?php $__env->startSection('contenido'); ?>

<form method="POST" action="<?php echo e(route('pedido.guardar')); ?>">
    <?php echo csrf_field(); ?>
    <p> Código
        <input name="codigo" value="<?php echo e(old('codigo')); ?>">
        <?php $__errorArgs = ['codigo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <p style="color: red;"><?php echo e($message); ?></p>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </p>

    <p>
        Unidades
        <input name="unidades" type="number" value="<?php echo e(old('unidades')); ?>">
        <?php $__errorArgs = ['unidades'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <p style="color: red;"><?php echo e($message); ?></p>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </p>

    <button>Pedir</button>
</form>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\cafeteria\resources\views/pedido/index.blade.php ENDPATH**/ ?>