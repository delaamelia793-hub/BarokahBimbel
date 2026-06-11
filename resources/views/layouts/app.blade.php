<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Barokah Bimbel</title>

    {{-- SB Admin 2 --}}
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

    {{-- Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body, html, #page-top, #wrapper {
            background-color: #EDECFF !important;
            height: 100%;
            font-family: 'Inter', sans-serif;
        }

        .custom-container {
            background-color: #ffffff;
            padding: 24px;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,.05);
        }

        .sidebar .collapse-inner {
            background-color: transparent;
        }

        .sidebar .collapse-item {
            color: rgba(255,255,255,0.85) !important;
            padding-left: 3rem;
        }

        .sidebar .collapse-item:hover {
            color: #ffffff !important;
            background-color: rgba(255,255,255,0.08);
        }

        .sidebar .collapse-item.active {
            color: #ffffff !important;
            background-color: rgba(255,255,255,0.15) !important;
        }
    
        /* MENU ACTIVE */
        .sidebar .nav-item.active .nav-link {
            background-color: rgba(255,255,255,0.15);
            border-radius: 0;
            color: #ffffff !important;
        }

        /* HOVER */
        .sidebar .nav-link:hover {
            background-color: rgba(255,255,255,0.08);
            border-radius: 0;
        }

    </style>
    

    @yield('styles')
</head>

<body id="page-top">
<div id="wrapper">
    @include('layouts.sidebar')
    <div id="content-wrapper" class="d-flex flex-column">

        <div id="content">
            @include('layouts.navbar')
            <div class="container-fluid">
                <div class="custom-container">
                    @yield('content')
                </div>
            </div>

        </div>
    </div>

</div>

{{-- JS --}}
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@yield('scripts')
</body>
</html>
