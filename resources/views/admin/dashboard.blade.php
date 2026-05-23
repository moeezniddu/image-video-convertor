@extends('layouts/layoutMaster')

@section('title', '')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/swiper/swiper.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css')}}" />
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}" />
@endsection

@section('page-style')
<!-- Page -->
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/cards-advance.css')}}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/swiper/swiper.js')}}">
</script>
<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
@endsection

@section('page-script')
<script src="{{asset('assets/js/dashboards-analytics.js')}}"></script>
@endsection

@section('content')

<div class="row">
  <!-- Website Analytics -->
  <div class="col-lg-12 mb-4">
    <div class="card card-congratulations" style="height:300px;">
      <div class="card-body text-center">
        <img
          src="{{asset('assets/img/elements/decore-left.png')}}"
          class="congratulations-img-left"
          alt="card-img-left"
        />
        <img
          src="{{asset('assets/img/elements/decore-right.png')}}"
          class="congratulations-img-right"
          alt="card-img-right"
        />

        <div class="text-center">
          <h1 class="mb-1 text-white mb-3">Greetings {{Auth::user()->first_name}},</h1>
          <p class="card-text m-auto w-75" style="font-size: 20px;">
            <strong>Welcome to Mediabox Convertor</strong>
          </p>
          <br><br><br>
          <p class="card-text m-auto w-75">
            Our service assists you in transforming your images and videos into a resolution and format suitable for mediabox, ensuring an enjoyable viewing experience.
          </p>
        </div>
      </div>
    </div>

  </div>
</div>
  <!--/ Website Analytics -->

  @endsection
