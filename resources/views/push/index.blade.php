@extends('layouts.app')

@section('page-title')
    {{ __('Email') }}
@endsection

@push('script-page')

    <script src="{{ asset('assets/js/vendors/dropzone/dropzone.js') }}"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
   $(document).ready(function () {
    $("#push_form").submit(function (e) {
        e.preventDefault(); // Prevent default form submission

        let formData = $(this).serialize();

        $.ajax({
            url: "{{ url('push') }}",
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

@endpush

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
@endsection

@section('content')
    {{ Form::open(['url' => 'push', 'method' => 'post', 'id' => 'push_form']) }}
    <div class="row mt-4">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div class="info-group">
                        <div class="row">

                            <div class="form-group col-md-6 col-lg-6">
                                <label>Select Tenants:</label>
                                <select class="form-control hidesearch unit @error('user_ids') is-invalid @enderror" name="user_ids[]" multiple >
                                    <option value="" disabled>Select Tenants...</option> <!-- Add a default placeholder option -->
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                    @endforeach
                                </select>
                                @error('user_ids')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-md-6 col-lg-6 ">
                                <label>Subject:</label>
                                <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror">
                            </div>
                            @error('subject')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <div class="col-md-12">
                                <label>Message:</label>
                                <textarea name="message" class="form-control" id ='classic-editor' ></textarea>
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
    {{ Form::close() }}

    <div id="messageBox" class="mt-3"></div>

    <script>
        $(document).ready(function () {
            $("#push_form").submit(function (e) {
                e.preventDefault(); // Prevent default form submission

                let formData = $(this).serialize();

                $.ajax({
                    url: "{{ url('push') }}",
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
@endsection
