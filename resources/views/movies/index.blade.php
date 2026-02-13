@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <h1 class="text-center mb-4">{{ __('app.movies.title') }}</h1>

        <div class="row g-3 justify-content-center mb-5">
            <div class="col-md-6">
                <input type="text" id="search-input" class="form-control form-control-lg fs-4 shadow-sm"
                    placeholder="{{ __('app.movies.search_placeholder') }}">
            </div>
            <div class="col-md-2">
                <select id="type-filter" class="form-select form-select-lg shadow-sm fs-4">
                    <option value="">{{ __('app.movies.all_types') }}</option>
                    <option value="movie">{{ __('app.movies.movie') }}</option>
                    <option value="series">{{ __('app.movies.series') }}</option>
                </select>
            </div>
        </div>

        <div class="row g-5" id="movie-list"></div>

        <div id="no-result" class="text-center py-5" style="display:none;">
            <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="100" class="opacity-50 mb-3">
            <h4 class="text-muted">{{ __('app.movies.no_results') }}</h4>
        </div>
    </div>

    <template id="tmpl-skeleton">
        <div class="col-12 col-md-4 col-lg-3">
            <div class="card h-100 border-0 shadow-sm" aria-hidden="true">
                <div class="placeholder-glow">
                    <div class="placeholder col-12" style="height: 350px;"></div>
                </div>
                <div class="card-body">
                    <h5 class="card-title placeholder-glow">
                        <span class="placeholder col-10"></span>
                    </h5>
                    <p class="card-text placeholder-glow">
                        <span class="placeholder col-4"></span>
                    </p>
                    <div class="placeholder col-12 btn disabled"></div>
                </div>
            </div>
        </div>
    </template>

    <template id="tmpl-movie-card">
        <div class="col-12 col-md-4 col-lg-3 movie-item">
            <div class="card h-100 border-0 shadow-sm hover-shadow transition">
                <img data-src=""
                    src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='450'%3E%3Crect fill='%23e9ecef' width='300' height='450'/%3E%3C/svg%3E"
                    class="card-img-top movie-poster lazy" alt="poster" style="height: 300px; object-fit: cover;"
                    onerror="this.onerror=null; this.src='https://placehold.co/350x500/6c757d/ffffff?text=Image+Not+Available';">
                <div class="card-body d-flex flex-column">
                    <h3 class="card-title fw-semibold mb-1 fs-3 movie-title text-truncate"></h3>
                    <p class="card-text fs-5 mb-3 movie-year"></p>
                    <a href="" class="btn btn-primary mt-auto fs-4 movie-link">{{ __('app.movies.detail') }}</a>
                </div>
            </div>
        </div>
    </template>

    <style>
        body {
            background-color: #f8f9fa;
        }

        .transition {
            transition: transform 0.2s;
        }

        .hover-shadow:hover {
            transform: translateY(-5px);
            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
        }

        .lazy {
            opacity: 0;
            transition: opacity 0.4s ease-in;
        }

        .lazy.loaded {
            opacity: 1;
        }
    </style>
@endsection

@section('scripts')
    <script src="{{ asset('js/movies.js') }}"></script>
@endsection
