<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Movie App') }}</title>

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href='//fonts.googleapis.com/css?family=Roboto:400,300' rel='stylesheet' type='text/css'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />


</head>

<body>
    @if (!Request::is('login') && !Request::is('/') && !Request::is('register'))
        <nav class="navbar navbar-expand-md py-3 shadow-sm">
            <div class="container">
                <button class="navbar-toggler mx-auto" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                    <ul class="navbar-nav fw-semibold">
                        <li class="nav-item px-3">
                            <a class="nav-link {{ Request::is('movies*') ? 'text-primary' : '' }} fs-4"
                                href="/movies">{{ __('app.nav.movies') }}</a>
                        </li>
                        <li class="nav-item px-3">
                            <a class="nav-link {{ Request::is('favorites*') ? 'text-primary' : '' }} fs-4"
                                href="/favorites">{{ __('app.nav.favorites') }}</a>
                        </li>
                        <li class="nav-item px-3">
                            <a class="nav-link fs-4 text-danger" href="/logout">{{ __('app.nav.logout') }}</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle fs-4" data-bs-toggle="dropdown" href="#">
                                {{ strtoupper(app()->getLocale()) }}
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item fs-4" href="{{ url('locale/en') }}">English</a>
                                <a class="dropdown-item fs-4" href="{{ url('locale/id') }}">Indonesia</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    @endif

    @yield('content')

    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    <script src="{{ asset('js/app.js') }}"></script>

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        console.log('Page loaded. CSRF Token:', $('meta[name="csrf-token"]').attr('content'));
    </script>

    @yield('scripts')
</body>

</html>
