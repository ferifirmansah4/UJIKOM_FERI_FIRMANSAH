<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Purple Admin</title>

    <!-- plugins:css -->
    <link rel="stylesheet" href="{{ asset('assets/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/font-awesome/css/font-awesome.min.css') }}">
    <!-- Layout styles -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" />
</head>
<body>
<div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
        <div class="content-wrapper d-flex align-items-center auth">
            <div class="row flex-grow">
                <div class="col-lg-4 mx-auto">
                    <div class="auth-form-light text-left p-5">
                        <div class="brand-logo">
                            <img src="{{ asset('assets/images/logo.svg') }}">
                        </div>
                        <h4>hallo silahkan login terlebih dahulu</h4>
                        <h6 class="font-weight-light">untuk masuk aplikasi ini</h6>

                        {{-- Form login Laravel --}}
                        <form action="{{ route('login') }}" method="POST" class="pt-3"  >
                            @csrf


                            {{-- Email --}}
                            <div class="form-group">
                                <input type="email" name="email" class="form-control form-control-lg"
                                       placeholder="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Password --}}
                            <div class="form-group">
                                <input type="password" name="password" class="form-control form-control-lg"
                                       placeholder="Password" required>
                                @error('password')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Remember me --}}
                            <div class="form-check mb-2">
                                <input type="checkbox" class="form-check-input" name="remember" id="remember">
                                <label class="form-check-label text-muted" for="remember">Keep me signed in</label>
                            </div>

                            {{-- Error login --}}
                            @if(session('error'))
                                <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif

                            {{-- Submit --}}
                            <div class="mt-3 d-grid gap-2">
                                <button type="submit"
                                        class="btn btn-block btn-gradient-primary btn-lg font-weight-medium auth-form-btn">
                                        MASUK
                                </button>
                            </div>

                            {{-- Forgot password --}}
                            <div class="my-2 d-flex justify-content-between align-items-center">
                                <a href="#" class="auth-link text-primary">Lupa password?</a>
                            </div>

                            {{-- Facebook --}}
                            <div class="mb-2 d-grid gap-2">
                                <button type="button" class="btn btn-block btn-facebook auth-form-btn">
                                    <i class="mdi mdi-facebook me-2"></i>masuk lewat facebook
                                </button>
                            </div>

                            <div class="text-center mt-4 font-weight-light">
                                apakah kamu tidak punya akun? <a href="{{ route('user.create') }}" class="text-primary">Create</a>
                            </div>
                        </form>
                        {{-- End Form login Laravel --}}
                    </div>
                </div>
            </div>
        </div>
        <!-- content-wrapper ends -->
    </div>
    <!-- page-body-wrapper ends -->
</div>
<!-- container-scroller -->

<!-- plugins:js -->
<script src="{{ asset('assets/vendors/js/vendor.bundle.base.js') }}"></script>
<!-- inject:js -->
<script src="{{ asset('assets/js/off-canvas.js') }}"></script>
<script src="{{ asset('assets/js/misc.js') }}"></script>
<script src="{{ asset('assets/js/settings.js') }}"></script>
<script src="{{ asset('assets/js/todolist.js') }}"></script>
<script src="{{ asset('assets/js/jquery.cookie.js') }}"></script>
</body>
</html>
