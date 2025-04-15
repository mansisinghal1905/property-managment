
<?php $__env->startSection('page-title'); ?>
    <?php echo e(__('Cheque')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startPush('script-page'); ?>
<!-- Add Toastr CSS in the <head> -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<!-- Add Toastr JS before closing </body> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
    $(document).on('change', '.tenant-status', function () {
    let unitId = $(this).data('cheque-id');
    let newStatus = $(this).val();

    $.ajax({
        url: "<?php echo e(route('chequeStatus')); ?>",
        type: "POST",
        data: {
            _token: "<?php echo e(csrf_token()); ?>",
            unit: unitId,
            status: newStatus
        },
        success: function (response) {
            if (response.success) {
                toastr.success(response.message);
            } else {
                toastr.error(response.message);
            }
        },
        error: function () {
            toastr.error('Something went wrong! Please try again.');
        }
    });
});

</script>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
    <li class="breadcrumb-item" aria-current="page"> <?php echo e(__('Cheque')); ?></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center g-2">
                        <div class="col">
                            <h5><?php echo e(__('Cheque List')); ?></h5>
                        </div>
                       
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="dt-responsive table-responsive">
                        <table class="table table-hover advance-datatable">
                            <thead>
                                <tr>
                                    <th><?php echo e(__('Unit Number')); ?></th>
                                    <th><?php echo e(__('Tenant Name')); ?></th>
                                    <th><?php echo e(__('Bank Name')); ?></th>
                                    <th><?php echo e(__('Cheque No.')); ?></th>
                                    <th><?php echo e(__('Amount')); ?></th>
                                    <th><?php echo e(__('Rent Duration')); ?></th>
                                    <th><?php echo e(__('Status')); ?></th>
                                    <th><?php echo e(__('Lease Start Date')); ?></th>
                                    <th><?php echo e(__('Lease Start Date')); ?></th>


                                 
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $cheques; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cheque): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e(!empty($cheque->unit) ? $cheque->units->unit_no : '-'); ?></td>
                                        <td><?php echo e(ucfirst(!empty($cheque->user) ? $cheque->user->first_name : '') . ' ' . ucfirst(!empty($cheque->user) ? $cheque->user->last_name : '')); ?> </td>
                                        <td><?php echo e(!empty($cheque->bank_name) ? $cheque->bank_name : '-'); ?> </td>
                                        <td><?php echo e(!empty($cheque->cheque_no) ? $cheque->cheque_no : '-'); ?></td>
                                        <td><?php echo e(!empty($cheque->amount) ? $cheque->amount : '-'); ?></td>
                                        <td><?php echo e(!empty($cheque->rent_duration) ? $cheque->rent_duration : '-'); ?></td>
                                       <td>
                                        <input type="hidden" name="unit" value="<?php echo e($cheque->unit); ?>">

                                            <select class="form-control tenant-status" data-cheque-id="<?php echo e($cheque->id); ?>">
                                                <option value="unearned" <?php echo e($cheque->status == 'unearned' ? 'selected' : ''); ?>>Unearned</option>
                                                <option value="earned" <?php echo e($cheque->status == 'earned' ? 'selected' : ''); ?>>Earned</option>
                                                <option value="cleared" <?php echo e($cheque->status == 'cleared' ? 'selected' : ''); ?>>Cleared</option>
                                                <option value="pending" <?php echo e($cheque->status == 'pending' ? 'selected' : ''); ?>>Uncleared</option>
                                                <option value="bounced" <?php echo e($cheque->status == 'bounced' ? 'selected' : ''); ?>>Bounced</option>
                                           
                                            </select>
                                        </td>
                                        <td><?php echo e(!empty($cheque->lease_start_date) ? $cheque->lease_start_date : '-'); ?></td>
                                        <td><?php echo e(!empty($cheque->lease_end_date) ? $cheque->lease_end_date : '-'); ?></td>
                                        
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </tbody>

                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\property-managment\resources\views/cheque/index.blade.php ENDPATH**/ ?>