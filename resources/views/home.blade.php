@extends('layouts/guestLayout')

@section('title', 'Image Conversion')

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/animate-css/animate.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}" />
    {{-- <link rel="stylesheet" href="{{asset('assets/vendor/libs/dropzone/dropzone.css')}}" /> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css" />
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <style>
        .active{
          color: #7367f0  !important;
          /* background: #7367f0 !important; */
        }

        .dropzoneDragArea {
            background-color: #fbfdff;
            border: 2px dashed #c0ccda;
            border-radius: 6px;
            padding: 60px;
            text-align: center;
            margin-bottom: 15px;
            cursor: pointer;
        }

        .dropzone {
            box-shadow: 0px 0px 0px 0px #fff;
            border: 0px;
        }

        .message {
            font-size: 20px;
        }

        img.lazy {
        width: 150px;
        height: 150px;
        display: block;

        /* optional way, set loading as background */
        /* background-image: url('/assets/img/giphy.gif');
        background-repeat: no-repeat;
        background-position: 50% 50%; */
    }
    </style>
@endsection

@section('content')

    <div class="row">
        <!-- Multi  -->
        <div class="col-12">
            <div class="card">
                <h5 class="card-header">Convert Image</h5>
                <div class="card-body">
                    <form action="{{ route('guest.upload') }}" name="demoform" id="demoform" method="POST"
                        class="dropzone" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <div id="dropzoneDragArea" class="dz-message dropzoneDragArea">
                                <div class="fallback">
                                    <input name="file" type="file" multiple />
                                </div>
                                <span class="message"><i class="fa fa-cloud-upload" aria-hidden="true"></i> Drop files here
                                    or click to upload</span>
                            </div>
                            <div class="dropzone-previews"></div>
                        </div>
                        <div class="container text-center">
                            <button type="submit" class="btn btn-md btn-primary" id="submit-btn"
                                value="0">Upload</button>
                        </div>
                    </form>
                    <!-- form end -->
                </div>
            </div>
        </div>
        <!-- Multi  -->
    </div>

    <div class="row mt-3">
        <div class="col-12 col-sm-12 col-md-12">
            <div class="card" style="background-color: #fbfdff">
                <h5 class="card-header">Gallery</h5>
                <div class="card-body" id="images">
                    {{-- <div class="row">
                      @if (!empty($images))
                      @php
                        $images = count($images);
                      @endphp
                        @for($image =0; $image<$images; $image++)
                            <div class="col-sm-2 col-md-2 col-2 mb-3">
                                <img src="{{Storage::url(session('images')[$image]) }}" class="lazy card-img-top" >
                                <div class="row">
                                    <div class="container text-center">
                                        <a href="/guest/download/{{ $image }}"
                                            class="btn btn-outline-success waves-effect mx-0 my-1 px-2 py-1"><span
                                                class="tf-icons ti ti-download m-0 p-0"
                                                style="font-size:15px; font-weight:bold"></span></a>
                                        <button class="btn btn-outline-danger waves-effect mx-0 my-1 px-2 py-1"
                                            data-bs-toggle="modal" data-bs-target="#removeModel{{ $image }}"><span
                                                class="tf-icons ti ti-trash m-0 p-0"
                                                style="font-size:15px; font-weight:bold"></span></button>
                                        <form action="{{ route('guest.remove') }}" method="post">
                                            @csrf
                                            <input name="id" type="hidden" value="{{ $image }}">
                                            <div class="modal fade" id="removeModel{{ $image }}" tabindex="-1"
                                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">Remove Image</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <h1 class="text-danger">Are you sure?</h1>

                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-danger">Remove</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endfor
                      @else
                            <p>Your Image Gallery is Empty!</p>
                      @endif
                    </div> --}}
                </div>
            </div>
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
    <script src="{{ asset('assets/vendor/libs/dropzone/dropzone.js') }}"></script>
@endsection

@section('page-script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
    <script src="{{asset('assets/js/jquery-lazy/jquery.lazy.min.js')}}"></script>
    <script>
        Dropzone.autoDiscover = false;
        let btnValue;
        let token = $('meta[name="csrf-token"]').attr('content');
        $(function() {
        // window.location.href ="guest/gallery"

            var myDropzone = new Dropzone(".dropzone", {
                previewsContainer: 'div.dropzone-previews',
                acceptedFiles: 'image/*',
                addRemoveLinks: true,
                autoProcessQueue: false,
                uploadMultiple: true,
                parallelUploads: 10,
                maxFiles: 10,
                paramName: "file",
                init: function() {
                    this.on('sending', function(file, xhr, formData) {
                        formData.append('value', btnValue);
                    });
                    this.on("success", function(file, response) {
                        $('#demoform')[0].reset();
                        $('.dropzone-previews').empty();
                        // location.reload();
                          $.ajax({
                              url: "{{ route('guest.gallery') }}",
                              type: "GET",
                              data: {
                                  _token: "{{ csrf_token() }}",
                              },
                              success: function(data) {
                                var div = document.getElementById('images');
                                div.innerHTML = data.card_body;
                              }
                          });
                    });
                    this.on("queuecomplete", function() {
                    });
                    this.on("error", function(file, response) {
                      console.log(file);
                      alert(response.message);
                    });
                }
            });
        });
        document.querySelector('#submit-btn').addEventListener('click', function(e) {
            e.preventDefault();
            btnValue = $("#submit-btn").val();
            var myDropzone = Dropzone.forElement('.dropzone');
            myDropzone.processQueue();
        });
    </script>

@endsection
