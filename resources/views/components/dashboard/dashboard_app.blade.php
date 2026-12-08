<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    {{-- CSS --}}
    @vite([
        // css js app
        'resources/css/app.css',
        'resources/js/app.js',
    ])
    @livewireStyles
    {{-- panggil css template --}}
    <link rel="stylesheet" href="{{ asset('css/ruang-admin.css') }}"> 
</head>
<body id="page-top " class=".container-fluid ">
    <div id="wrapper">
        @yield('content')
        @if ($errors->any() || session('form_failure'))
            <div class="position-fixed top-0 end-0 mt-5" style="z-index: 1090; width: min(95vw, 480px); max-height: 85vh; overflow: auto;">
                @if ($errors->any() || session('form_failure'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm mx-3 mt-2 mb-2" role="alert" aria-live="assertive">
        <strong>Periksa kembali data Anda.</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pesan"></button>
        @if (session('form_failure'))
            <div>{{ session('form_failure') }}</div>
        @endif
        @if ($errors->any())
            <ul class="mb-0 mt-1 ps-3">
                @foreach (array_unique($errors->all()) as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        @endif
    </div>
@endif
            </div>
        @endif
    </div>

    {{-- JS template --}}
    <script src="{{ asset('js/ruang-admin.js') }}"></script> 
    @livewireScripts
</body>
</html>
