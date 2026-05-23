@php
$containerNav = $containerNav ?? 'container-fluid';
$navbarDetached = ($navbarDetached ?? '');
@endphp

<!-- Navbar -->

  <nav class="layout-navbar navbar navbar-expand-xl navbar-expand-sm navbar-expand-lg navbar-expand-md navbar-expand-xl align-items-center bg-navbar-theme" id="layout-navbar">
    <div class="{{$containerNav}}">
      <div class="navbar-brand app-brand demo d-none d-xl-flex py-0 me-4" >
        <a href="{{url('/')}}" class="app-brand-link gap-2">
          <span class="app-brand-logo demo">
            @include('_partials.macros',["height"=>20])
          </span>
          <span class="app-brand-text demo menu-text fw-bold">{{config('variables.templateName')}}</span>
        </a>
      </div>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav flex-row align-items-center me-auto mb-2 mb-lg-0">
          <!-- Image Convertor -->
          <li class="nav-item">
              <a class="nav-link active" href="{{ route('home') }}"  id="image" style="width: 9rem;">
               Image Convertor
              </a>
          </li>
          <!--Image Convertor -->
          <!-- Video Convertor -->
          <li class="nav-item">
              <a class="nav-link" href="{{ route('guest.video-convertor') }}" id="video" style="width: 8rem;">
                Video Convertor
              </a>
          </li>
          <!--Video Convertor -->
        </ul>

        <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
              <ul class="navbar-nav flex-row align-items-center ms-auto">
                <!-- Style Switcher -->
                <li class="nav-item me-2 me-xl-0">
                  <a class="nav-link style-switcher-toggle hide-arrow" href="javascript:void(0);">
                    <i class='ti ti-md'></i>
                  </a>
                </li>
                <!--/ Style Switcher -->
                <!-- User -->
                <li class="nav-item me-2 me-xl-0">
                  <div class="nav-link hide-arrow h-auto align-middle" >
                      <a  href="{{ Route::has('login') ? route('login') : 'javascript:void(0)' }}" >
                        <i class='ti ti-login '></i><span>Login</span>
                      </a>
                    </div>
                </li>
                <!--/ User -->
              </ul>
          </div>
      </div>
        <!-- Search Small Screens -->
        <div class="navbar-search-wrapper search-input-wrapper {{ isset($menuHorizontal) ? $containerNav : '' }} d-none">
          <input type="text" class="form-control search-input {{ isset($menuHorizontal) ? '' : $containerNav }} border-0" placeholder="Search..." aria-label="Search...">
          <i class="ti ti-x ti-sm search-toggler cursor-pointer"></i>
        </div>
    </div>
  </nav>
  <!-- / Navbar -->
