<x-guest-layout>
<img src="{{ asset('websiteassets/images/logo/Logo.png') }}"
        alt="Logo"
        style="width:200px;display:block;margin:0 auto 20px;">
    <link href="https://fonts.googleapis.com/css?family=Bubblegum+Sans|Nova+Mono|Roboto+Condensed" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Parisienne&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('style/form.css') }}">

    <div class="content">
        <section>
            <div class="register-wrapper">
                <div class="register-block">

                    

                    <h3 class="register-title">Verify Your Email</h3>

                    <p class="verify-text">
                        Before continuing, please verify your email address by clicking the link we just emailed you.
                        If you didn't receive the email, we'll gladly send you another.
                    </p>

                    @if (session('status') == 'verification-link-sent')
                        <div class="success-message">
                            A new verification link has been sent to your email address.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf

                        <input type="submit" value="Resend Verification Email">
                    </form>

                    <div class="verify-links">

                        <a href="{{ route('profile.show') }}" class="verify-btn">
                            Edit Profile
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit" class="logout-btn">
                                Log Out
                            </button>
                        </form>

                    </div>

                </div>
            </div>
        </section>
    </div>

</x-guest-layout>