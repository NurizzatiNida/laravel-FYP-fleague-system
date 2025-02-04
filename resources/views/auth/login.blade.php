<!DOCTYPE html>
<html lang="en">
<head>
    <title>F-League Sign-In</title>
    <link rel="shortcut icon" href="{{ asset('metronic/assets/media/head.png') }}" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css">
    @include('global.css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    </head>
<body>
    <div class="container-custom">
        <!-- Left Panel -->
        <div class="left-panel">
            <h1>Welcome to F-League</h1>
        </div>

        <!-- Right Panel -->
        <div class="right-panel">
            <div class="form-container">
                <h1>Sign In</h1>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <!-- Email Input -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-md-end">{{ __('Email Address') }}</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="Enter your email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <!-- Password Input -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-md-end">{{ __('Password') }}</label>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Enter your password" required autocomplete="current-password">
                        <div class="col-md-6">
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div> </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">
                            {{ __('Remember Me') }}
                        </label>
                    </div>



                    <!-- Error Message for Too Many Attempts -->
                    @if (session('error'))
                        <div class="alert alert-danger" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                        
                    <!-- Login Button -->
                    <button type="submit" class="btn btn-custom w-100 py-2 fw-bold">Log In</button>

                    <!-- Footer Links -->
                    <div class="form-footer">
                        <p class="mt-3 mb-0">Don't have an account? 
                            <a href="{{ route('register') }}">Sign Up</a>
                        </p>
                        <p class="mt-2 mb-0">
                        <a href="{{ route('password.request') }}" class="text-muted">Forgot your password?</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>