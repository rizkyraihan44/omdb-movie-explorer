@extends('layouts.app')

@section('content')
    <div class="container py-5">

        <h2 class="mb-5">Favorite Movies</h2>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row g-4" id="favorites-list">
            @forelse($favorites as $fav)
                <div class="col-6 col-md-4 col-lg-3" data-favorite-id="{{ $fav->imdb_id }}">
                    <div class="card h-100 shadow-sm">
                        <img src="{{ $fav->poster }}" class="card-img-top" style="height:300px; object-fit:cover;"
                            onerror="this.onerror=null; this.src='https://placehold.co/350x500/6c757d/ffffff?text=Image+Not+Available';">
                        <div class="card-body d-flex flex-column">
                            <h3 class="card-title fw-bold mb-1">{{ $fav->title }}</h3>
                            <p class="card-text text-muted fs-4 mb-3">{{ $fav->year }}</p>

                            <form class="remove-favorite-form" data-imdb-id="{{ $fav->imdb_id }}"
                                data-title="{{ $fav->title }}">
                                <input type="hidden" name="imdb_id" value="{{ $fav->imdb_id }}">
                                <button type="submit" class="btn btn-danger btn-sm w-100 fs-4">
                                    Remove
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="bi bi-heart" style="font-size: 3rem;"></i>
                        <h4 class="mt-3">No favorites yet</h4>
                        <p>Start adding movies to your favorites!</p>
                    </div>
                </div>
            @endforelse
        </div>

    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/favorites.js') }}"></script>
@endsection
