<x-guest-layout>

    <img src="{{ asset('websiteassets/images/logo/Logo.png') }}"
         alt="Logo"
         style="width:200px;display:block;margin:0 auto 20px;">

    <link href="https://fonts.googleapis.com/css?family=Bubblegum+Sans|Nova+Mono|Roboto+Condensed" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Parisienne&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('style/login.css') }}">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    @session('status')
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ $value }}
        </div>
    @endsession

    <div class="content">
        <section>
            <div class="register-wrapper">
                <div class="register-block">

                    <h3 class="register-title">Create an account</h3>

                    <x-validation-errors class="mb-4" />

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="Enter your email">

                        <!-- Password Field -->
                        <div class="password-box">
                            <input type="password"
                                   id="password"
                                   name="password"
                                   placeholder="Enter your password">

                            <i class="fa-solid fa-eye toggle-password"
                               id="eye"
                               onclick="togglePassword()"></i>
                        </div>

                        <div class="block mt-4">

                            <label style="display:flex;align-items:center;margin-bottom:20px;">
                                <input type="checkbox"
                                       name="remember"
                                       style="width:auto;height:20px;margin-right:10px;">
                                Remember Me
                            </label>

                            @if (Route::has('password.request'))
                                <div class="forgot-password">
                                    <a href="{{ route('password.request') }}">
                                        Forgot your password?
                                    </a>
                                </div>
                            @endif

                        </div>

                        <input type="submit" value="Log In">

                        <div class="mt-3">
                            Don't have an account?
                            <a href="{{ route('register') }}">
                                Register
                            </a>
                        </div>

                    </form>

                </div>
            </div>
        </section>
    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById("password");
            const eye = document.getElementById("eye");

            if (password.type === "password") {
                password.type = "text";
                eye.classList.remove("fa-eye");
                eye.classList.add("fa-eye-slash");
            } else {
                password.type = "password";
                eye.classList.remove("fa-eye-slash");
                eye.classList.add("fa-eye");
            }
        }
    </script>

</x-guest-layout>