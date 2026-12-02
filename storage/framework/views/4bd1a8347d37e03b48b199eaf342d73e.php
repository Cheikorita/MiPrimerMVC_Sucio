<?php $__env->startSection('titulo', 'Horario'); ?>

<?php $__env->startSection('contenido'); ?>
    <h2>Resumen de Pedido:</h2>
    <p> Has pedido <?php echo e($pedido['unidades']); ?> unidades del producto <?php echo e($pedido['codigo']); ?> </p>
    <p> Total: <?php echo e(number_format($pedido['total'], "2", ",", ".")); ?> €</p>
    <p> hecho con éxito</p>


<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\cafeteria\resources\views/pedido/ok.blade.php ENDPATH**/ ?>