@extends('front.layouts.app')

@section('main')
    <section class="section-5">
        <div class="container my-5">
            <div class="py-lg-2">&nbsp;</div>
            <div class="row d-flex justify-content-center">
                <div class="col-md-5">
                    <div class="card shadow border-0 p-5">
                        <h1 class="h3">Register</h1>
                        <form action="" name="registrationform" id="registrationform">
                            <div class="alert alert-danger print-error-msg" style="display:none">
                                <ul></ul>
                            </div>
                            <div class="mb-3">
                                <label for="" class="mb-2">Name*</label>
                                <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name">
                            </div>
                            <div class="mb-3">
                                <label for="" class="mb-2">Email*</label>
                                <input type="text" name="email" id="email" class="form-control" placeholder="Enter Email">
                            </div>
                            <div class="mb-3">
                                <label for="" class="mb-2">Password*</label>
                                <input type="password" name="password" id="password" class="form-control" placeholder="Enter Password">
                            </div>
                            <div class="mb-3">
                                <label for="" class="mb-2">Confirm Password*</label>
                                <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Please Confirm Password">
                            </div>
                            <button class="btn btn-primary mt-2">Register</button>
                        </form>
                    </div>
                    <div class="mt-4 text-center">
                        <p>Have an account? <a href="{{ route('account.login') }}">Login</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('customJs')
    <script>
        $("#registrationform").submit(function(e) {
            e.preventDefault();
            var data = $(this).serialize();
            $.ajax({
                url: '{{ route('account.processRegistration') }}',
                type: 'post',
                data: data,
                dataType: 'json',
                success: function(response) {
                    console.log(response);
                },
                error: function(response) {
                    var errorBox = $('#registrationform').find(".print-error-msg");
                    var errorList = errorBox.find("ul");
                    window.location.href = '{{ route('account.login') }}';

                    errorList.html('');

                    if (response.responseJSON && response.responseJSON.errors) {
                        $.each(response.responseJSON.errors, function(key, value) {
                            errorList.append('<li>' + value + '</li>');
                        });
                        errorBox.css('display', 'block');
                    } else {
                        errorBox.css('display', 'none');
                    }
                }
            });
        });
    </script>
@endsection
