@extends('be.master')
@section('menu')
    @include('be.menu')
@endsection
@section('main')
    <!-- Navbar -->
    <nav class="card navbar navbar-main navbar-expand-lg px-0 m-4 shadow-sm border-radius-xl border border-light" id="navbarBlur" navbar-scroll="true">
      <div class="container-fluid py-1 px-3">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
            <li class="breadcrumb-item text-sm"><a class="opacity-7 text-dark" href="javascript:;">Pages</a></li>
            <li class="breadcrumb-item text-sm text-dark active" aria-current="page">{{ $title }}</li>
          </ol>
          <h6 class="font-weight-bolder mb-0">{{ $title }}</h6>
        </nav>
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
          <div class="ms-md-auto pe-md-3 d-flex align-items-center">
          </div>
          <ul class="navbar-nav justify-content-end">
            <li class="nav-item d-flex align-items-center">
              <a class="btn btn-outline-secondary btn-sm mb-0 me-3" href="javascript:;">+ ENTER VEHICLE</a>
            </li>
            <li class="nav-item d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-body font-weight-bold px-0">
                <i class="fa fa-user me-sm-1"></i>
                <span class="d-sm-inline d-none">Sign Out</span>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <!-- End Navbar -->
    <div class="container-fluid py-4">
      <div class="row">
        <div class="col-lg-3 mb-lg-0 mb-4">
          <div class="h-100 shadow-sm">
            <div class="p-4 text-center">
              <div class="p-3 bg-light rounded">
                <p class="text-sm text-uppercase text-muted mb-1">{{ now()->format('l') }}</p>
                <p class="text-xs text-secondary mb-4">{{ now()->format('j F Y') }}</p>
                <h2 id="clock" class="mb-0 text-dark">{{ now()->format('H:i:s') }}</h2>
              </div>
            </div>
          </div>
        </div>

        </div>
      </div>
    </div>

    <script>
        function updateClock() {
            const clock = document.getElementById('clock');
            if (!clock) return;
            const now = new Date();
            const hours = now.getHours().toString().padStart(2, '0');
            const minutes = now.getMinutes().toString().padStart(2, '0');
            const seconds = now.getSeconds().toString().padStart(2, '0');
            clock.textContent = `${hours}:${minutes}:${seconds}`;
        }
        setInterval(updateClock, 1000);
        updateClock();

        @if (session('success'))
            swal('Success', '{{ session('success') }}', 'success');
        @endif
        @if (session('error'))
            swal('Error', '{{ session('error') }}', 'error');
        @endif
      </script>
@endsection