@extends('layouts/layoutMaster')

@section('title', 'Users Uploads')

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
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Users Uploads</h5>
            {{-- <a href="/admin/users/create" class="btn btn-primary">Add New User</a> --}}
        </div>
        <div class="card-datatable table-responsive">
            <table class="datatables-users table" id="users-table">
                <thead class="border-top">
                    <tr>
                        <th>User Id</th>
                        <th>Media Type</th>
                        <th>Original Resolution</th>
                        <th>Original Formate</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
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
@endsection

@section('page-script')

    <script>
        (function() { // webpackBootstrap
            /******/
            "use strict";
            var __webpack_exports__ = {};
            $(function() {
                "use strict";
                // csrf token
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $('#users-table').DataTable({
                    responsive: true,
                    processing: true,
                    serverSide: true,
                    ajax: '{!! route("admin.uploads.media") !!}',
                    columns: [
                       {
                            data: 'user_id',
                            name: 'user_id'
                        },
                        {
                            data: 'media_type',
                            name: 'media_type'
                        },
                        {
                            data: 'original_resolution',
                            name: 'original_resolution'
                        },
                        // {
                        //     data: 'new_resolution',
                        //     name: 'new_resolution'
                        // },
                        {
                            data: 'original_format',
                            name: 'original_format'
                        },
                        // {
                        //     data: 'path',
                        //     name: 'path'
                        // },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false
                        }
                    ],
                    drawCallback: function(settings) {

                    }
                });
                // delete user
                $(document).on('click', '.delete-btn', function() {
                    var user_id = $(this).data('id'),
                        dtrModal = $('.dtr-bs-modal.show');

                    // hide responsive modal in small screen
                    if (dtrModal.length) {
                        dtrModal.modal('hide');
                    }

                    // sweetalert for confirmation of delete
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, delete it!',
                        customClass: {
                            confirmButton: 'btn btn-primary me-3',
                            cancelButton: 'btn btn-label-secondary'
                        },
                        buttonsStyling: false
                    }).then(function(result) {
                        if (result.value) {
                            // delete the data
                            $.ajax({
                                type: 'DELETE',
                                url: "".concat(baseUrl, "users/").concat(user_id)
                                    .concat(
                                        "/delete"),
                                success: function success() {
                                    Swal.fire({
                                        title: 'Deleted!',
                                        text: 'The User has been deleted.',
                                        icon: 'success',
                                        customClass: {
                                            confirmButton: 'btn btn-primary me-3',
                                            cancelButton: 'btn btn-label-secondary'
                                        },
                                        buttonsStyling: false
                                    }).then(function(result) {
                                        if (result.value) {
                                            // reload the table
                                            $('#users-table').DataTable().ajax.reload();
                                        }
                                    });
                                },
                                error: function error(_error) {
                                    console.log(_error);
                                }
                            });

                            // success sweetalert

                        } else if (result.dismiss === Swal.DismissReason.cancel) {
                            Swal.fire({
                                title: 'Cancelled',
                                text: 'The User is not deleted!',
                                icon: 'error',
                                customClass: {
                                    confirmButton: 'btn btn-success'
                                }
                            });
                        }
                    });
                });

            });
            var __webpack_export_target__ = window;
            for (var i in __webpack_exports__) __webpack_export_target__[i] = __webpack_exports__[i];
            if (__webpack_exports__.__esModule) Object.defineProperty(__webpack_export_target__, "__esModule", {
                value: true
            });
            /******/
        })();
    </script>

@endsection
