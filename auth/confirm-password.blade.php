<x-guest-layout>

    <img src="{{ asset('websiteassets/images/logo/Logo.png') }}"
         alt="Logo"
         style="width:200px;display:block;margin:0 auto 20px;">

    <link href="https://fonts.googleapis.com/css?family=Bubblegum+Sans|Nova+Mono|Roboto+Condensed" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Parisienne&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style/confirmpassword.css">

    <div class="content">
        <section>
            <div class="register-wrapper">
                <div class="register-block">

                    <h3 class="register-title">Confirm Password</h3>

                    <div style="color:#fff;font-size:16px;margin-bottom:20px;text-align:center;">
                        This is a secure area of the application. Please confirm your password before continuing.
                    </div>

                    <x-validation-errors class="mb-4" />

                    <form method="POST" action="{{ route('password.confirm') }}">
                        @csrf

                        <input
                            type="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                            autocomplete="current-password"
                            autofocus
                        >

                        <input type="submit" value="Confirm Password">

                    </form>

                </div>
            </div>
        </section>
    </div>

</x-guest-layout>