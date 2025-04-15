@extends('layouts.app')
@section('page-title')
    {{ __('Tenant') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item" aria-current="page"> {{ __('Tenant') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="card ">
                <div class="card-header">
                    <div class="row align-items-center g-2">
                        <div class="col">
                            <h5>{{ __('Tenant List') }}</h5>
                        </div>
                        @can('create tenant')
                            <div class="col-auto">
                                <a class="btn btn-secondary" href="{{ route('tenant.create') }}" data-size="md"> <i
                                        class="ti ti-circle-plus align-text-bottom"></i> {{ __('Create Tenant') }}</a>
                            </div>
                        @endcan
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="dt-responsive table-responsive">
                        <table class="table table-hover advance-datatable">
                            <thead>
                                <tr>
                                    <th>{{ __('Name') }}</th>
                                    <th>{{ __('Email') }}</th>
                                    <th>{{ __('Phone') }}</th>
                                    <th>{{ __('Property') }}</th>
                                    <th>{{ __('Unit Number') }}</th>
                                    <th>{{ __('Amount') }}</th>
                                    <th>{{ __('Lease Start Date') }}</th>
                                    <th>{{ __('Lease End Date') }}</th>

                                    @if (Gate::check('show tenant') || Gate::check('edit tenant') || Gate::check('delete tenant'))
                                        <th class="text-right">{{ __('Action') }}</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tenants as $tenant)
                                    <tr>
                                        
                                        <td>{{ ucfirst(!empty($tenant->user) ? $tenant->user->first_name : '') . ' ' . ucfirst(!empty($tenant->user) ? $tenant->user->last_name : '') }} </td>
                                        <td>{{ !empty($tenant->user) ? $tenant->user->email : '-' }} </td>
                                        <td>{{ !empty($tenant->user) ? $tenant->user->phone_number : '-' }}</td>
                                        <td>{{ !empty($tenant->properties) ? $tenant->properties->name : '-' }}</td>
                                        <td>{{ !empty($tenant->units) ? $tenant->units->unit_no : '-' }}</td>
                                        <td>{{ !empty($tenant->amount) ? $tenant->amount : 'N/A' }}</td>
                                        <td>{{ dateFormat($tenant->lease_start_date) }}</td>
                                        <td>{{ dateFormat($tenant->lease_end_date) }}</td>

                                        @if (Gate::check('show tenant') || Gate::check('edit tenant') || Gate::check('delete tenant'))
                                            <td class="text-right">
                                                <div class="cart-action tenantbuttonstyle">
                                                        
                                                    @can('show tenant')
                                                        <a class="text-secondary"
                                                            data-url="{{ route('tenant.show', $tenant->id) }}"
                                                            href="{{ route('tenant.show', $tenant->id) }}" data-size="lg" data-title="{{ __('Show tenant') }}"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-original-title="{{ __('show') }}">
                                                            <i data-feather="eye"></i></a>
                                                    @endcan
                                                    @can('edit tenant')
                                                        <a class="text-secondary"
                                                            data-url="{{ route('tenant.edit', $tenant->id) }}"
                                                            href="{{ route('tenant.edit', $tenant->id) }}" data-size="lg" data-title="{{ __('Edit tenant') }}"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-original-title="{{ __('Edit') }}">
                                                            <i data-feather="edit"></i></a>
                                                    @endcan
                                                    @can('delete tenant')

                                                    {!! Form::open([
                                                                    'method' => 'DELETE',
                                                                    'route' => ['tenant.destroy', $tenant->id],
                                                                    'id' => 'tenant-' . $tenant->id,
                                                                ]) !!}
                                                        <a class=" text-danger confirm_dialog" data-bs-toggle="tooltip"
                                                            data-bs-original-title="{{ __('Delete') }}" href="#"> <i
                                                                data-feather="trash-2"></i></a>
                                                    @endcan

                                                    <a class="text-secondary"
                                                            data-url="{{ route('tenant.get', $tenant->id) }}"
                                                            href="{{ route('tenant.get',$tenant->id) }}" data-size="lg" data-title="{{ __('Create Contract') }}"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-original-title="{{ __('Create Contract') }}">
                                                            <i data-feather="file-plus"></i>
                                                        </a>
                                                    {!! Form::close() !!}
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach

                            </tbody>

                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>
@endsection
