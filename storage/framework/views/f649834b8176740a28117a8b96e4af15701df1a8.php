<div class="modal-body">
    <div class="product-card">
        <div class="row">
            
            <div class="col-6">
                <p class="mb-1 mt-2">
                    <b><?php echo e(__('Expense Title')); ?> :</b>
                    <?php echo e($expense->title); ?>

                </p>
            </div>
            <div class="col-6">
                <p class="mb-1 mt-2">
                    <b><?php echo e(__('Expense Number')); ?> :</b>
                    <?php echo e(expensePrefix() . $expense->expense_id); ?>

                </p>
            </div>
            <div class="col-6">
                <p class="mb-1 mt-2">
                    <b><?php echo e(__('Expense Type')); ?> :</b>
                    <?php echo e(!empty($expense->types) ? $expense->types->title : '-'); ?>

                </p>
            </div>
            <div class="col-6">
                <p class="mb-1 mt-2">
                    <b><?php echo e(__('Property')); ?> :</b>
                    <?php echo e(!empty($expense->properties) ? $expense->properties->name : '-'); ?>

                </p>
            </div>
            <div class="col-6">
                <p class="mb-1 mt-2">
                    <b><?php echo e(__('Unit')); ?> :</b>
                    <?php echo e(!empty($expense->units) ? $expense->units->name : '-'); ?>

                </p>
            </div>
            <div class="col-6">
                <p class="mb-1 mt-2">
                    <b><?php echo e(__('Date')); ?> :</b>
                    <?php echo e(dateFormat($expense->date)); ?>

                </p>
            </div>
            <div class="col-6">
                <p class="mb-1 mt-2">
                    <b><?php echo e(__('Amount')); ?> :</b>
                    <?php echo e(priceFormat($expense->amount)); ?>

                </p>
            </div>
            <div class="col-6">
                <p class="mb-1 mt-2">
                    <b><?php echo e(__('Receipt')); ?> :</b>

                    <?php if(!empty($expense->receipt)): ?>
                        <a href="<?php echo e(asset(Storage::url('upload/receipt')) . '/' . $expense->receipt); ?>"
                            download="download"><i data-feather="download"></i></a>
                    <?php else: ?>
                        -
                    <?php endif; ?>

                </p>
            </div>
            <div class="col-12">
                <p class="mb-1 mt-2">
                    <b><?php echo e(__('Notes')); ?> :</b>
                    <?php echo e($expense->notes); ?>

                </p>
            </div>
        </div>
    </div>
</div>
<?php /**PATH E:\laragon\www\property-managment\resources\views/expense/show.blade.php ENDPATH**/ ?>