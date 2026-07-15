<x-guest-layout>

    <img src="{{ asset('websiteassets/images/logo/Logo.png') }}"
         alt="Logo"
         class="logo-img">

    <link href="https://fonts.googleapis.com/css?family=Bubblegum+Sans|Nova+Mono|Roboto+Condensed" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Parisienne&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('style/forgotpassword.css') }}">

    @session('status')
        <div class="success-message">
            {{ $value }}
        </div>
    @endsession

    <div class="content">
        <section>
            <div class="forgot-wrapper">

                <div class="forgot-block">

                    <h3 class="forgot-title">Forgot Password</h3>

                    <p class="forgot-text">
                        Forgot your password? No problem. Enter your email address and we'll send you a password reset link.
                    </p>

                    <x-validation-errors class="mb-4" />

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your Email"
                            required
                            autocomplete="username"
                        >

                        <input type="submit" value="Send Reset Link">

                    </form>

                </div>

            </div>
        </section>
    </div>

</x-guest-layout>