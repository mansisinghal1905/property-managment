@extends('layouts.app')
@section('page-title')
    {{ __('Cheque') }}
@endsection
@push('script-page')
<!-- Add Toastr CSS in the <head> -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<!-- Add Toastr JS before closing </body> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
    $(document).on('change', '.tenant-status', function () {
    let unitId = $(this).data('cheque-id');
    let newStatus = $(this).val();

    $.ajax({
        url: "{{ route('chequeStatus') }}",
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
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
@endpush
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item" aria-current="page"> {{ __('Cheque') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center g-2">
                        <div class="col">
                            <h5>{{ __('Cheque List') }}</h5>
                        </div>
                       
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="dt-responsive table-responsive">
                        <table class="table table-hover advance-datatable">
                            <thead>
                                <tr>
                                    <th>{{ __('Unit Number') }}</th>
                                    <th>{{ __('Tenant Name') }}</th>
                                    <th>{{ __('Bank Name') }}</th>
                                    <th>{{ __('Cheque No.') }}</th>
                                    <th>{{ __('Amount') }}</th>
                                    <th>{{ __('Rent Duration') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Lease Start Date') }}</th>
                                    <th>{{ __('Lease Start Date') }}</th>


                                 
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cheques as $cheque)
                                    <tr>
                                        <td>{{ !empty($cheque->unit) ? $cheque->units->unit_no : '-' }}</td>
                                        <td>{{ ucfirst(!empty($cheque->user) ? $cheque->user->first_name : '') . ' ' . ucfirst(!empty($cheque->user) ? $cheque->user->last_name : '') }} </td>
                                        <td>{{ !empty($cheque->bank_name) ? $cheque->bank_name : '-' }} </td>
                                        <td>{{ !empty($cheque->cheque_no) ? $cheque->cheque_no : '-' }}</td>
                                        <td>{{ !empty($cheque->amount) ? $cheque->amount : '-' }}</td>
                                        <td>{{ !empty($cheque->rent_duration) ? $cheque->rent_duration : '-' }}</td>
                                       <td>
                                        <input type="hidden" name="unit" value="{{ $cheque->unit }}">

                                            <select class="form-control tenant-status" data-cheque-id="{{ $cheque->id }}">
                                                <option value="unearned" {{ $cheque->status == 'unearned' ? 'selected' : '' }}>Unearned</option>
                                                <option value="earned" {{ $cheque->status == 'earned' ? 'selected' : '' }}>Earned</option>
                                                <option value="cleared" {{ $cheque->status == 'cleared' ? 'selected' : '' }}>Cleared</option>
                                                <option value="pending" {{ $cheque->status == 'pending' ? 'selected' : '' }}>Uncleared</option>
                                                <option value="bounced" {{ $cheque->status == 'bounced' ? 'selected' : '' }}>Bounced</option>
                                           
                                            </select>
                                        </td>
                                        <td>{{ !empty($cheque->lease_start_date) ? $cheque->lease_start_date : '-' }}</td>
                                        <td>{{ !empty($cheque->lease_end_date) ? $cheque->lease_end_date : '-' }}</td>
                                        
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
