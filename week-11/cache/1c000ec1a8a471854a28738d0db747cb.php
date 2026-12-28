<h1>Invoices</h1>

<?php $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <p>
        <?php echo e($invoice['invoice_number']); ?> -
        $<?php echo e($invoice['amount']); ?> -
        <?php if($invoice['paid']): ?>
            Paid
        <?php else: ?>
            Unpaid
        <?php endif; ?>
    </p>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH C:\xampp\htdocs\php\week-11/views/invoices.blade.php ENDPATH**/ ?>