@extends('layouts/layoutMaster')

@section('title', 'New User')

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/animate-css/animate.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}" />
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">New User</h4>
        </div>
        <div class="card-body">
            <form id="addUser" action="{{ route('admin.users.save') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="first_name" class="form-label">First Name</label>
                    <input type="text" class="form-control" id="first_name" name="first_name"
                        value="{{ old('first_name') }}">
                </div>
                <div class="mb-3">
                    <label for="last_name" class="form-label">Last Name</label>
                    <input type="text" class="form-control" id="last_name" name="last_name"
                        value="{{ old('last_name') }}">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password">
                </div>
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" id="password_confirmation"
                        name="password_confirmation">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
@endsection


@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/moment/moment.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/formvalidation/dist/js/FormValidation.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/formvalidation/dist/js/plugins/Bootstrap5.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/formvalidation/dist/js/plugins/AutoFocus.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/cleavejs/cleave.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/cleavejs/cleave-phone.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"
    integrity="sha512-rstIgDs0xPgmG6RX1Aba4KV5cWJbAMcvRCVmglpam9SoHZiUCyQVDdH2LPlxoHtrv17XWblE/V/PP+Tr04hbtA=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

@endsection

@section('page-script')

    <script>
        $(function() {
            $('#addUser').validate({
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },

                // remove error color
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                },
                rules: {
                    first_name: {
                        required: true,
                        minlength: 3,
                        maxlength: 50
                    },
                    last_name: {
                        required: true,
                        minlength: 3,
                        maxlength: 50
                    },
                    email: {
                        required: true,
                        email: true,
                        minlength: 3,
                        maxlength: 50
                    },
                    password: {
                        required: true,
                        minlength: 8,
                        maxlength: 50
                    },
                    password_confirmation: {
                        required: true,
                        minlength: 8,
                        maxlength: 50,
                        equalTo: "#password"
                    },
                    // status: {
                    //     required: true
                    // }
                },
                messages: {
                    first_name: {
                        required: "Please enter a name",
                        minlength: "Your name must consist of at least 3 characters",
                        maxlength: "Your name must consist of at most 50 characters"
                    },
                    last_name: {
                        required: "Please enter a name",
                        minlength: "Your name must consist of at least 3 characters",
                        maxlength: "Your name must consist of at most 50 characters"
                    },
                    username: {
                        required: "Please enter a username",
                        minlength: "Your username must consist of at least 3 characters",
                        maxlength: "Your username must consist of at most 50 characters"
                    },
                    email: {
                        required: "Please enter email",
                        email: "Please enter a valid email address",
                    },
                    password: {
                        required: "Please enter password",
                        minlength: "Your password must consist of at least 8 characters",
                        maxlength: "Your password must consist of at most 50 characters"
                    },
                    password_confirmation: {
                        required: "Please enter password",
                        minlength: "Your password must consist of at least 8 characters",
                        maxlength: "Your password must consist of at most 50 characters",
                        equalTo: "Password does not match"
                    },
                },
                submitHandler: function(form) {
                    form.submit();
                }
            });
        });
    </script>
    <script>
          function readURL(input) {
              //get data-update
              var update = $(input).attr('data-update');
              console.log(update);
              if (input.files && input.files[0]) {
                  var reader = new FileReader();

                  reader.onload = function(e) {
                      if (update == 'yes') {
                          $('.image-updated img').attr('src', "");
                          $('.image-updated img').attr('src', e.target.result);
                      } else {
                          $('.image-selected').show();
                          $('.image-selected img').attr('src', e.target.result);
                      }
                  }

                  reader.readAsDataURL(input.files[0]);
              }
          }
      </script>

@endsection
