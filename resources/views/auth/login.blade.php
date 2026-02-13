@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="row justify-content-center align-items-center" style="min-height: 100vh">
            <div class="col-md-4">
                <div class="card p-3 shadow">
                    <div class="card-heading text-center">
                        <h3>Login</h3>
                    </div>
                    <div class="card-body">
                        @if (session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif
                        <form action="{{ url('login') }}" method="POST">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <div class="form-group">
                                <label for="username" class="fs-4 fw-semibold">Username</label>
                                <input type="text" name="username" class="form-control fs-4" required>
                            </div>
                            <div class="form-group mb-7">
                                <label for="password" class="fs-4 fw-semibold">Password</label>
                                <input type="password" name="password" class="form-control fs-4" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block fs-4">Login</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
