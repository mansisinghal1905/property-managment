<?php $__env->startSection('page-title'); ?>
    <?php echo e(__('Tenant')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
    <li class="breadcrumb-item" aria-current="page"> <?php echo e(__('Tenant')); ?></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-sm-12">
            <div class="card ">
                <div class="card-header">
                    <div class="row align-items-center g-2">
                        <div class="col">
                            <h5><?php echo e(__('Tenant List')); ?></h5>
                        </div>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create tenant')): ?>
                            <div class="col-auto">
                                <a class="btn btn-secondary" href="<?php echo e(route('tenant.create')); ?>" data-size="md"> <i
                                        class="ti ti-circle-plus align-text-bottom"></i> <?php echo e(__('Create Tenant')); ?></a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="dt-responsive table-responsive">
                        <table class="table table-hover advance-datatable">
                            <thead>
                                <tr>
                                    <th><?php echo e(__('Name')); ?></th>
                                    <th><?php echo e(__('Email')); ?></th>
                                    <th><?php echo e(__('Phone')); ?></th>
                                    <th><?php echo e(__('Property')); ?></th>
                                    <th><?php echo e(__('Unit Number')); ?></th>
                                    <th><?php echo e(__('Amount')); ?></th>
                                    <th><?php echo e(__('Lease Start Date')); ?></th>
                                    <th><?php echo e(__('Lease End Date')); ?></th>

                                    <?php if(Gate::check('show tenant') || Gate::check('edit tenant') || Gate::check('delete tenant')): ?>
                                        <th class="text-right"><?php echo e(__('Action')); ?></th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $tenants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tenant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        
                                        <td><?php echo e(ucfirst(!empty($tenant->user) ? $tenant->user->first_name : '') . ' ' . ucfirst(!empty($tenant->user) ? $tenant->user->last_name : '')); ?> </td>
                                        <td><?php echo e(!empty($tenant->user) ? $tenant->user->email : '-'); ?> </td>
                                        <td><?php echo e(!empty($tenant->user) ? $tenant->user->phone_number : '-'); ?></td>
                                        <td><?php echo e(!empty($tenant->properties) ? $tenant->properties->name : '-'); ?></td>
                                        <td><?php echo e(!empty($tenant->units) ? $tenant->units->unit_no : '-'); ?></td>
                                        <td><?php echo e(!empty($tenant->amount) ? $tenant->amount : 'N/A'); ?></td>
                                        <td><?php echo e(dateFormat($tenant->lease_start_date)); ?></td>
                                        <td><?php echo e(dateFormat($tenant->lease_end_date)); ?></td>

                                        <?php if(Gate::check('show tenant') || Gate::check('edit tenant') || Gate::check('delete tenant')): ?>
                                            <td class="text-right">
                                                <div class="cart-action tenantbuttonstyle">
                                                        
                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('show tenant')): ?>
                                                        <a class="text-secondary"
                                                            data-url="<?php echo e(route('tenant.show', $tenant->id)); ?>"
                                                            href="<?php echo e(route('tenant.show', $tenant->id)); ?>" data-size="lg" data-title="<?php echo e(__('Show tenant')); ?>"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-original-title="<?php echo e(__('show')); ?>">
                                                            <i data-feather="eye"></i></a>
                                                    <?php endif; ?>
                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit tenant')): ?>
                                                        <a class="text-secondary"
                                                            data-url="<?php echo e(route('tenant.edit', $tenant->id)); ?>"
                                                            href="<?php echo e(route('tenant.edit', $tenant->id)); ?>" data-size="lg" data-title="<?php echo e(__('Edit tenant')); ?>"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-original-title="<?php echo e(__('Edit')); ?>">
                                                            <i data-feather="edit"></i></a>
                                                    <?php endif; ?>
                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete tenant')): ?>

                                                    <?php echo Form::open([
                                                                    'method' => 'DELETE',
                                                                    'route' => ['tenant.destroy', $tenant->id],
                                                                    'id' => 'tenant-' . $tenant->id,
                                                                ]); ?>

                                                        <a class=" text-danger confirm_dialog" data-bs-toggle="tooltip"
                                                            data-bs-original-title="<?php echo e(__('Delete')); ?>" href="#"> <i
                                                                data-feather="trash-2"></i></a>
                                                    <?php endif; ?>

                                                    <a class="text-secondary"
                                                            data-url="<?php echo e(route('tenant.get', $tenant->id)); ?>"
                                                            href="<?php echo e(route('tenant.get',$tenant->id)); ?>" data-size="lg" data-title="<?php echo e(__('Create Contract')); ?>"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-original-title="<?php echo e(__('Create Contract')); ?>">
                                                            <i data-feather="file-plus"></i>
                                                        </a>
                                                    <?php echo Form::close(); ?>

                                                </div>
                                            </td>
                                        <?php endif; ?>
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

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\property-managment\resources\views/tenant/index.blade.php ENDPATH**/ ?>