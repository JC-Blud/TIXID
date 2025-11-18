@extends('templates.app')

@section('content')
    <form class="w-25 d-block mx-auto my-5" method="post" action="{{ Route('login.auth') }}">
        @csrf
        {{-- nama Session seperti nama with () --}}
        @if (Session::get('ok'))
            <div class="alert alert-success">{{ Session::get('ok') }}</div>
        @endif
        @if (Session::get('error'))
            <div class="alert alert-danger w-100">{{ Session::get('error') }}</div>
        @endif
        <!-- Email input -->
        <div data-mdb-input-init class="form-outline mb-4">
            @error('email')
                <small class="text-danger">
                    {{ $message }}
                </small>
            @enderror
            <input type="email" id="form2Example1"
                class="form-control @error('email')
                is-invalid
            @enderror" name="email" />
            <label class="form-label" for="form2Example1">Email</label>
        </div>

        <!-- Password input -->
        @error('password')
            {{$message}}
        @enderror
        <div data-mdb-input-init class="form-outline mb-4">
            <input type="password" id="form2Example2" class="form-control @error('password')
                is-invalid
            @enderror" name="password" />
            <label class="form-label" for="form2Example2">Password</label>
        </div>

        <!-- 2 column grid layout for inline styling -->
        <div class="row mb-4">
            <div class="col d-flex justify-content-center">
                <!-- Checkbox -->
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="form2Example34" checked />
                    <label class="form-check-label" for="form2Example34"> Ingat Saya </label>
                </div>
            </div>

            <div class="col">
                <!-- Simple link -->
                <a href="#!">Lupa Password?</a>
            </div>
        </div>

        <!-- Submit button -->
        <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block mb-4">Sign In</button>

        <!-- Register buttons -->
        <div class="text-center">
            <p>Not a member? <a href="{{ route('signup') }}">Register</a></p>
            <p>or sign up with:</p>
            <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                <i class="fab fa-facebook-f"></i>
            </button>

            <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                <i class="fab fa-google"></i>
            </button>

            <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                <i class="fab fa-twitter"></i>
            </button>

            <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                <i class="fab fa-github"></i>
            </button>
        </div>
    </form>
@endsection
