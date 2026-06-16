@extends('layouts.auth.login-reg')

@section('content')
<div class="container auth-page">
    <div class="auth-card card border-0 shadow-sm">
        <div class="card-body">
            <h1 class="h3 text-center mb-4">{{ __('Registration') }}</h1>

            <form method="POST" action="{{ route('register.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="full_name" class="form-label">{{ __('Full Name') }}</label>
                    <input id="full_name" type="text" class="form-control @error('full_name') is-invalid @enderror"
                        name="full_name" value="{{ old('full_name') }}" placeholder="Full Name"
                        required autocomplete="full_name" autofocus>

                    @error('full_name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="user_name" class="form-label">{{ __('Username') }}</label>
                    <input id="user_name" type="text" class="form-control @error('user_name') is-invalid @enderror"
                        name="user_name" placeholder="Username"
                        value="{{ old('user_name') }}" required autocomplete="user_name">

                    @error('user_name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">{{ __('Password') }}</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                        name="password" placeholder="Password"
                        required autocomplete="new-password">

                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password-confirm" class="form-label">{{ __('Confirm Password') }}</label>
                    <input id="password-confirm" type="password" class="form-control"
                        name="password_confirmation" placeholder="Confirm Password"
                        required autocomplete="new-password">
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} onclick="toggleSubmitButton()">

                    <label class="form-check-label" for="remember">
                        By checking this box, you consent to our collection and processing of your personal data in accordance with our
                        <a href="https://www.taguig.gov.ph/data-privacy-act/" target="_blank" rel="noopener">Privacy Policy</a>.
                    </label>
                </div>

                <button type="submit" class="btn btn-primary auth-submit w-100" id="submit-button" disabled>
                    {{ __('Create Account') }}
                </button>

                <p class="text-center mt-4 mb-0">
                    {{ __('Already have an account?') }}
                    <a href="{{ route('login') }}" class="text-decoration-none">{{ __('Login') }}</a>
                </p>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleSubmitButton() {
        const checkbox = document.getElementById('remember');
        const submitButton = document.getElementById('submit-button');
        submitButton.disabled = !checkbox.checked;
    }
</script>
@endsection
