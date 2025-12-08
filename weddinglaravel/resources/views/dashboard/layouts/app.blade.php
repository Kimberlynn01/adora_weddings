<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashbords')</title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/vendors/iconly/bold.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/vendors/perfect-scrollbar/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="shortcut icon" href="assets/images/favicon.svg" type="image/x-icon">
</head>

@stack('styles')
<style>
    #app {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        /* Pastikan mengambil tinggi viewport penuh */
    }

    /* Konten utama (Main content) harus meregang */
    #main {
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .page-content {
        flex-grow: 1;
        /* Biarkan konten utama mengambil semua ruang yang tersedia */
    }

    /* Fixed Footer di bagian bawah viewport */
    .fixed-bottom-footer {
        position: fixed;
        bottom: 0;
        width: 100%;
        z-index: 1030;
        /* Pastikan di atas konten lain */
        background-color: var(--bs-light);
        /* Sesuaikan background agar tidak transparan */
        padding: 10px;
        /* Tambahkan padding agar tidak terlalu mepet */
        box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.1);
        /* Tambahkan shadow ringan */
    }
</style>

<body>
    <div id="app">
        {{-- Sidebar --}}
        @include('dashboard.layouts.partials.sidebar')
        {{-- Content Main --}}
        <div id="main">
            {{-- Header Content --}}
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>

            <div class="page-heading">
                <h3>@yield('name_header')</h3>

                <nav aria-label="breadcrumb" class="breadcrumb-header">
                    <ol class="breadcrumb">
                        {{-- Logika: Jika halaman aktif adalah 'Dashboard', tampilkan hanya satu item. --}}
                        @if (Request::is('dashboard') || Request::is('dashboard/'))
                            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                        @else
                            {{-- 1. Link Dasar (Dashboard) --}}
                            <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>

                            {{-- 2. Item Perantara (Berdasarkan data yang dikirim dari controller/view) --}}
                            @if (isset($breadcrumbs) && is_array($breadcrumbs))
                                @foreach ($breadcrumbs as $breadcrumb)
                                    <li class="breadcrumb-item">
                                        {{-- Cek apakah ada link yang disediakan --}}
                                        @if (isset($breadcrumb['link']))
                                            <a href="{{ $breadcrumb['link'] }}">{{ $breadcrumb['name'] }}</a>
                                        @else
                                            {{ $breadcrumb['name'] }}
                                        @endif
                                    </li>
                                @endforeach
                            @endif

                            {{-- 3. Item Aktif (Selalu menggunakan nama halaman saat ini) --}}
                            <li class="breadcrumb-item active" aria-current="page">
                                @yield('name_header', 'Page')
                            </li>
                        @endif
                    </ol>
                </nav>
            </div>
            <div class="page-content">
                @yield('content')
            </div>

            <footer class="">
                <div class="footer clearfix mb-0 text-muted">
                    <div class="float-start">
                        <p>2021 &copy; Mazer</p>
                    </div>
                    <div class="float-end">
                        <p>Crafted with <span class="text-danger"><i class="bi bi-heart"></i></span> by <a
                                href="http://ahmadsaugi.com">A. Saugi</a></p>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="{{ asset('assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/apexcharts/apexcharts.js') }}"></script>
    <script src="{{ asset('assets/js/pages/dashboard.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>

    @stack('scripts')

</body>

</html>
