<!DOCTYPE html>
<html lang="en">

@include('includes.styles')
@stack('after-styles')

<body class="bg-gradient-primary">

<div class="container">

    <!-- Outer Row -->
    <div class="row justify-content-center align-items-center" style="min-height: 100vh;">

        <div class="col-xl-5 col-lg-4 col-md-6">

            <div class="card o-hidden border-0 shadow-lg">
                <div class="card-body p-5">

                    <div class="text-center mb-4">
                        <h1 class="h4 text-gray-900">Register Account</h1>
                    </div>

                    <!-- Form Register -->
                    <form method="POST" action="{{ route('register') }}" class="user">
                        @csrf

                        <div class="form-group">
                            <input type="text"
                                   name="name"
                                   class="form-control form-control-user @error('name') is-invalid @enderror"
                                   placeholder="Full Name"
                                   value="{{ old('name') }}"
                                   required>
                            @error('name')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <input type="email"
                                   name="email"
                                   class="form-control form-control-user @error('email') is-invalid @enderror"
                                   placeholder="Email Address"
                                   value="{{ old('email') }}"
                                   required>
                            @error('email')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <input type="password"
                                   name="password"
                                   class="form-control form-control-user @error('password') is-invalid @enderror"
                                   placeholder="Password"
                                   required>
                            @error('password')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control form-control-user"
                                   placeholder="Confirm Password"
                                   required>
                        </div>

                        <button type="submit" class="btn btn-primary btn-user btn-block">
                            Register
                        </button>

                        <div class="text-center mt-3">
                            <a href="{{ route('login') }}">
                                Sudah punya akun? Login
                            </a>
                        </div>

                    </form>
                    <!-- End Form Register -->

                </div>
            </div>

        </div>

    </div>

</div>

@include('includes.script')
@stack('after-scripts')

</body>
</html>
