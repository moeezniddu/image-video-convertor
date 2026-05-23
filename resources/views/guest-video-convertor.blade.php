@extends('layouts/guestLayout')

@section('title', 'Video Conversion')

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/animate-css/animate.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}" />
    {{-- <link rel="stylesheet" href="{{asset('assets/vendor/libs/dropzone/dropzone.css')}}" /> --}}
    <link rel="stylesheet" href="{{ asset('assets/css/dropzone.min.css')}}" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <style>
      .active{
          color: #7367f0  !important;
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
		.dropzone{
			box-shadow: 0px 0px 0px 0px #fff;
			border: 0px;
		}
    .message{
      font-size: 20px;
    }
    .item{position:relative}
      img.playOverlay{
        position:absolute;
        /* top: 68%;
        left: 82%; */
        top: 35%;
        left: 40%;
        width: 40px;
        height: 40px;
      }
    </style>
@endsection

@section('content')

        <div class="row">
          <!-- Multi  -->
          <div class="col-12 col-sm-12 col-md-12">
            <div class="card">
              <h5 class="card-header">Convert Video</h5>
              <div class="card-body">
                <form action="{{ route('guest.upload-video') }}" name="demoform" id="demoform" method="POST" class="dropzone" enctype="multipart/form-data">
                  @csrf
                  <div class="form-group">
                      <div id="dropzoneDragArea" class="dz-message dropzoneDragArea">
                        <div class="fallback">
                            <input name="file" type="file" multiple />
                        </div>
                        <span class="message"><i class="fa fa-cloud-upload" aria-hidden="true"></i> Drop files here or click to upload</span>
                      </div>
                      <div class="dropzone-previews"></div>
                  </div>
                  <div class="container text-center">
                      <button type="submit" class="btn btn-md btn-primary" id="submit-btn" value="0">Upload</button>
                  </div>
                </form>
                <!-- form end -->
              </div>
            </div>
          </div>
          <!-- Multi  -->
        </div>

        <div class="row mt-3">
          <div class="col-12">
            <div class="card"  style="background-color: #fbfdff">
              <h5 class="card-header">Gallery</h5>
              <div class="card-body" id="videos">
                {{-- <div class="row"> --}}
                  {{-- @forelse ($videos as $video) --}}
                    {{-- <div class="col-sm-2 mb-3">
                      @if($video->status)
                          <div class="ratio ratio-16x9">
                            <img src="{{ $video->full_video_path }}" class="card-img-top" >
                            <img class="playOverlay" src="{{asset('assets/img/grey-play.png')}}"  alt="">
                          </div>
                      @else
                          <div class="ratio ratio-16x9">
                            <img  src="{{asset('/assets/img/giphy.gif')}}"  alt="">
                          </div>
                      @endif
                        <div class="row">
                            <div class="container text-center">
                              @if($video->status)
                                <a href="/conversion/videos/download/{{$video->id}}" class="btn btn-outline-success waves-effect mx-0 my-1 px-2 py-1"><span class="tf-icons ti ti-download m-0 p-0" style="font-size:15px; font-weight:bold"></span></a>
                                <button class="btn btn-outline-danger waves-effect mx-0 my-1 px-2 py-1" data-bs-toggle="modal" data-bs-target="#removeModel{{$video->id }}"><span class="tf-icons ti ti-trash m-0 p-0" style="font-size:15px; font-weight:bold"></span></button>
                              @endif
                                  <form action="{{route('conversion.images.remove')}}" method="post">
                                    @csrf
                                    <input name="id" type="hidden" value="{{$video->id}}">
                                    <div class="modal fade" id="removeModel{{$video->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Remove Video</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                <h1 class="text-danger">Are you sure?</h1>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-danger">Remove</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                              </div>
                        </div>
                    </div> --}}
                    {{-- @empty
                      <p>Your Video Gallery is Empty!</p>
                    @endforelse
                  {!! $videos->links('pagination::bootstrap-5') !!} --}}
              {{-- </div> --}}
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
    <script src="{{asset('assets/vendor/libs/dropzone/dropzone.js')}}"></script>
@endsection

@section('page-script')
{{-- <script src="{{asset('assets/js/forms-file-upload.js')}}"></script> --}}
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script> --}}
<script src="{{asset('assets/js/dropzone.min.js')}}"></script>
<script>
  Dropzone.autoDiscover = false;
  let btnValue;
  let token = $('meta[name="csrf-token"]').attr('content');
  $(function() {

    var video = document.getElementById("video");
    video.classList.add("active");
    var video = document.getElementById("image");
    video.classList.remove("active");

  var myDropzone = new Dropzone(".dropzone", {
    previewsContainer: 'div.dropzone-previews',
    addRemoveLinks: true,
    autoProcessQueue: false,
    uploadMultiple: true,
    parallelUploads: 10,
    acceptedFiles:"video/*",
    maxFiles: 10,
    paramName: "file",
    init:function() {
      this.on('sending', function(file, xhr, formData){
        document.getElementById("submit-btn").disabled = true;
        formData.append('value', btnValue);
		  });
      this.on("success", function (file, response) {
            //reset the form
            $('#demoform')[0].reset();
            //reset dropzone
            $('.dropzone-previews').empty();
            // location.reload();
            $.ajax({
                  url: "{{ route('guest.video-gallery') }}",
                  type: "GET",
                  data: {
                      _token: "{{ csrf_token() }}",
                    },
                  success: function(data) {
                    console.log( data.card_body);
                      var div = document.getElementById('videos');
                      div.innerHTML = data.card_body;
                    }
              });
            document.getElementById("submit-btn").disabled = false;
            // get_gallery();
        });
        this.on("queuecomplete", function () {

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
