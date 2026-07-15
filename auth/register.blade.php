<x-guest-layout>
<img src="{{ asset('websiteassets/images/logo/Logo.png') }}"
        alt="Logo"
        style="width:200px;display:block;margin:0 auto 20px;">

    <link href="https://fonts.googleapis.com/css?family=Bubblegum+Sans|Nova+Mono|Roboto+Condensed" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Parisienne&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('style/form.css') }}">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <div class="content">
        <section>
            <div class="register-wrapper">
                <div class="register-block">

                    <h3 class="register-title">Registration Form</h3>
                    <p>Create an account using the form below.</p>

                    <x-validation-errors class="mb-4" />

                    <form action="{{ route('register') }}" method="POST">
                        @csrf

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Enter your name"
                            required>

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your email"
                            required>

                        <input
                            type="text"
                            name="address"
                            value="{{ old('address') }}"
                            placeholder="Enter your address">

                        <input
                            type="text"
                            name="number"
                            value="{{ old('number') }}"
                            placeholder="Enter your number">

                        <!-- Password -->
                        <div class="password-box">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Enter your password"
                                required>

                            <i class="fa-solid fa-eye toggle-password"
                               onclick="togglePassword('password', this)"></i>
                        </div>

                        <!-- Confirm Password -->
                        <div class="password-box">
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Confirm password"
                                required>

                            <i class="fa-solid fa-eye toggle-password"
                               onclick="togglePassword('password_confirmation', this)"></i>
                        </div>

                        @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                            <label style="display:flex;align-items:center;margin:15px 0;">
                                <input type="checkbox" name="terms" required style="margin-right:10px;">
                                I agree to the
                                <a href="{{ route('terms.show') }}" style="margin:0 5px;">Terms</a>
                                and
                                <a href="{{ route('policy.show') }}" style="margin-left:5px;">Privacy Policy</a>
                            </label>
                        @endif

                        <input type="submit" value="Create my account">

                        <div style="margin-top:20px;text-align:center;">
                            Already registered?
                            <a href="{{ route('login') }}">Login</a>
                        </div>

                    </form>

                </div>
            </div>
        </section>
    </div>

    <script>
        function togglePassword(fieldId, icon) {
            const input = document.getElementById(fieldId);

            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }
    </script>

</x-guest-layout>