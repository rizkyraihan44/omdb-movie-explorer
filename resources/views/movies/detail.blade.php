@extends('layouts.app')

@section('content')
    <div class="container py-5">

        <a href="{{ url('/movies') }}" class="btn btn-outline-secondary fs-4 btn-sm px-3 rounded-pill mb-4">
            <i class="bi bi-arrow-left"></i> ← {{ __('app.detail.back_to_list') }}
        </a>

        @if ($movie && $movie->Response == 'True')
            <div class="row g-4">

                <div class="col-md-4 col-lg-3">
                    <div class="card border-0 shadow-sm">
                        <img data-src="{{ $movie->Poster != 'N/A' ? $movie->Poster : 'https://placehold.co/350x500?text=No+Image' }}"
                            src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='350' height='500'%3E%3Crect fill='%23e9ecef' width='350' height='500'/%3E%3C/svg%3E"
                            class="img-fluid rounded-3 shadow lazy-detail" alt="{{ $movie->Title }}">
                    </div>
                </div>

                <div class="col-md-8 col-lg-9">
                    <div class="ps-md-4">
                        <h1 class="display-5 fw-bold mb-1">{{ $movie->Title }}</h1>
                        <p class="fs-3 text-secondary mb-4">
                            <span class="badge bg-light text-dark border">{{ $movie->Year }}</span>
                            <span class="ms-2">{{ $movie->Genre }}</span>
                        </p>

                        <div class="row mb-4">
                            <div class="col-sm-6">
                                <div class="p-3 bg-light rounded-3 shadow-sm border-start border-primary border-4">
                                    <p class="text-muted d-block text-uppercase fs-4 fw-bold">
                                        {{ __('app.detail.imdb_rating') }}</p>
                                    <span class="fs-4 fw-bold text-dark"><i class="fa-solid fa-star text-warning"></i>
                                        {{ $movie->imdbRating }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="movie-metadata mb-4">
                            <p class="mb-2"><strong class="text-dark fs-4">{{ __('app.detail.director') }}:</strong> <span
                                    class="text-muted fs-4">{{ $movie->Director }}</span></p>
                            <p class="mb-2"><strong class="text-dark fs-4">{{ __('app.detail.actors') }}:</strong> <span
                                    class="text-muted fs-4">{{ $movie->Actors }}</span></p>
                        </div>

                        <hr class="my-4 opacity-10">

                        <h5 class="fw-bold mb-3 fs-3">{{ __('app.detail.plot') }}</h5>
                        <p class="lead text-secondary fs-4" style="line-height: 1.8;">
                            {{ $movie->Plot }}
                        </p>

                        @if ($isFavorite)
                            <button class="btn btn-secondary fs-4" disabled>
                                {{ __('app.detail.already_in_favorites') }}
                            </button>
                        @else
                            <form method="POST" action="{{ url('/favorite/add') }}" id="add-favorite-form">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <input type="hidden" name="imdb_id" value="{{ $movie->imdbID }}">
                                <input type="hidden" name="title" value="{{ $movie->Title }}">
                                <input type="hidden" name="year" value="{{ $movie->Year }}">
                                <input type="hidden" name="poster" value="{{ $movie->Poster }}">

                                <button type="submit" class="btn btn-warning fs-4" id="add-favorite-btn">
                                    <i class="bi bi-heart-fill"></i> {{ __('app.detail.add_to_favorites') }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @else
            <div class="alert alert-danger shadow-sm border-0 rounded-3">
                <i class="bi bi-exclamation-triangle"></i> {{ __('app.movies.no_results') }}
            </div>
        @endif

    </div>
@endsection


@section('styles')
    <style>
        .lazy-detail {
            opacity: 0;
            transition: opacity 0.4s ease-in;
        }

        .lazy-detail.loaded {
            opacity: 1;
        }
    </style>
@endsection

@section('scripts')
    <script src="{{ asset('js/detail.js') }}"></script>
@endsection
