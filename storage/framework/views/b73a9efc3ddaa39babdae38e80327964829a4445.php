

<?php $__env->startSection('page-title'); ?>
    <?php echo e(__('Email')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('script-page'); ?>

    <script src="<?php echo e(asset('assets/js/vendors/dropzone/dropzone.js')); ?>"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
   $(document).ready(function () {
    $("#push_form").submit(function (e) {
        e.preventDefault(); // Prevent default form submission

        let formData = $(this).serialize();

        $.ajax({
            url: "<?php echo e(url('push')); ?>",
            type: "POST",
            data: formData,
            dataType: "json",
            success: function (response) {
                toastr.success(response.message, "Success");

                // Delay page reload to let the user see the success message
                setTimeout(function () {
                    location.reload();
                }, 2000); // Refresh after 2 seconds
            },
            error: function (xhr) {
                let errorMessage = xhr.responseJSON ? xhr.responseJSON.message : "Something went wrong!";
                toastr.error(errorMessage, "Error");
            }
        });
    });
});


</script>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php echo e(Form::open(['url' => 'push', 'method' => 'post', 'id' => 'push_form'])); ?>

    <div class="row mt-4">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div class="info-group">
                        <div class="row">

                            <div class="form-group col-md-6 col-lg-6">
                                <label>Select Tenants:</label>
                                <select class="form-control hidesearch unit <?php $__errorArgs = ['user_ids'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="user_ids[]" multiple >
                                    <option value="" disabled>Select Tenants...</option> <!-- Add a default placeholder option -->
                                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($user->id); ?>"><?php echo e($user->name); ?> (<?php echo e($user->email); ?>)</option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php $__errorArgs = ['user_ids'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <span class="text-danger"><?php echo e($message); ?></span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="form-group col-md-6 col-lg-6 ">
                                <label>Subject:</label>
                                <input type="text" name="subject" class="form-control <?php $__errorArgs = ['subject'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            </div>
                            <?php $__errorArgs = ['subject'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <div class="col-md-12">
                                <label>Message:</label>
                                <textarea name="message" class="form-control" id = 'classic-editor' ></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="group-button text-end">
                <button type="submit" class="btn btn-secondary btn-rounded" id="push-submit">Send Email</button>
            </div>
        </div>
    </div>
    <?php echo e(Form::close()); ?>


    <div id="messageBox" class="mt-3"></div>

    <script>
        $(document).ready(function () {
            $("#push_form").submit(function (e) {
                e.preventDefault(); // Prevent default form submission

                let formData = $(this).serialize();

                $.ajax({
                    url: "<?php echo e(url('push')); ?>",
                    type: "POST",
                    data: formData,
                    dataType: "json",
                    success: function (response) {
                        $("#messageBox").html('<p class="text-success">' + response.message + '</p>');
                    },
                    error: function (xhr) {
                        let errorMessage = xhr.responseJSON ? xhr.responseJSON.message : "Something went wrong!";
                        $("#messageBox").html('<p class="text-danger">' + errorMessage + '</p>');
                    }
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\property-managment\resources\views/push/index.blade.php ENDPATH**/ ?>