<!DOCTYPE html>
<html lang="en">
<head>
    <title>Reset Password</title>
    <link rel="shortcut icon" href="{{ asset('metronic/assets/media/head.png') }}" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    @include('global.css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body id="kt_body" class="bg-body">
    <div class="d-flex flex-column flex-root">
        <div class="d-flex flex-column flex-column-fluid position-relative">
            <div class="d-flex flex-center flex-column flex-column-fluid p-10 pb-lg-20">
                <a href="/" class="mb-12">
                    <img alt="Logo" src="{{ URL::asset('metronic/assets/media/bawah1.png') }}" class="h-150px" />
                </a>
                <div class="w-lg-800px bg-body rounded shadow-lg p-10 p-lg-15 mx-auto">
                    <form class="form w-100" method="POST" action="{{ route('password.update') }}">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="text-center mb-10">
                            <h1 class="text-dark mb-3">Reset Your Password</h1>
                            <div class="text-gray-400 fw-bold fs-4">
                                Enter your email, new password, and confirm the password below.
                            </div>
                        </div>

                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        <div class="fv-row mb-10">
                            <label class="form-label fs-6 fw-bolder text-dark">Email Address</label>
                            <input id="email" 
                                   type="email" 
                                   class="form-control form-control-lg form-control-solid @error('email') is-invalid @enderror"
                                   name="email" 
                                   value="{{ $email ?? old('email') }}" 
                                   required 
                                   autofocus />
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="fv-row mb-10 position-relative">
                            <label class="form-label fs-6 fw-bolder text-dark">New Password</label>
                            <div class="input-group">
                                <input id="password" 
                                       type="password" 
                                       class="form-control form-control-lg form-control-solid @error('password') is-invalid @enderror" 
                                       name="password" 
                                       required />
                                <span class="input-group-text">
                                    <i id="toggle-password" class="fa fa-eye-slash cursor-pointer"></i>
                                </span>
                            </div>
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="fv-row mb-10 position-relative">
                            <label class="form-label fs-6 fw-bolder text-dark">Confirm Password</label>
                            <div class="input-group">
                                <input id="password-confirm" 
                                       type="password" 
                                       class="form-control form-control-lg form-control-solid" 
                                       name="password_confirmation" 
                                       required />
                                <span class="input-group-text">
                                    <i id="toggle-password-confirm" class="fa fa-eye-slash cursor-pointer"></i>
                                </span>
                            </div>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-lg btn-primary w-100 mb-5">
                                <span class="indicator-label">Reset Password</span>
                                <span class="indicator-progress">Please wait...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @include('global.js')
    <script>
        document.getElementById('toggle-password').addEventListener('click', function () {
            const password = document.getElementById('password');
            const icon = this;

            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                password.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        });

        document.getElementById('toggle-password-confirm').addEventListener('click', function () {
            const passwordConfirm = document.getElementById('password-confirm');
            const icon = this;

            if (passwordConfirm.type === 'password') {
                passwordConfirm.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                passwordConfirm.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        });
    </script>
</body>
</html>
