<!DOCTYPE html>
<html lang="en">

@include('includes.styles')
@stack('after-styles')
<body class="bg-gradient-primary">

    <div class="container">

    <!-- Outer Row: center horizontal & vertical -->
        <div class="row justify-content-center align-items-center" style="min-height: 100vh;">

            <div class="col-xl-4 col-lg-4 col-md-6">

                <div class="card o-hidden border-0 shadow-lg">
                    <div class="card-body p-5">
                        
                        <div class="text-center mb-4">
                            <h1 class="h4 text-gray-900">Welcome Back!</h1>
                        </div>

                        <!-- Form Login -->
                        <form method="POST" action="{{ route('login') }}" class="user">
                            @csrf

                            <div class="form-group">
                                <input type="email" name="email" 
                                    class="form-control form-control-user @error('email') is-invalid @enderror"
                                    placeholder="Enter Email Address..." value="{{ old('email') }}" required autofocus>
                                @error('email')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <input type="password" name="password" 
                                    class="form-control form-control-user @error('password') is-invalid @enderror"
                                    placeholder="Password" required>
                                @error('password')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <div class="custom-control custom-checkbox small">
                                    <input type="checkbox" name="remember" class="custom-control-input" id="customCheck">
                                    <label class="custom-control-label" for="customCheck">Remember Me</label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-user btn-block">
                                Login
                            </button>
                            <div class="text-center mt-3">
                                <a href="{{ route('register') }}">
                                    Belum punya akun? Daftar disini
                                </a>
                            </div>

                        </form>
                        <!-- End Form Login -->

                    </div>
                </div>

            </div>

        </div>
    </div>

    @include('includes.script')
    @stack('after-scripts')

</body>

</html>