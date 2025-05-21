@extends('layouts.app')

@section('content')
<style>
    body {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        background-color: #fcfcfc;
    }

    .login-container {
        display: flex;
        min-height: 100vh;
        align-items: center;
        justify-content: center;
    }

    .login-box {
        background-color:  #cce4de;
        display: flex;
        width: 90%;
        max-width: 1100px;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

.login-form {
    flex: 1;
    padding: 60px 40px;
    animation: slideInForm 1s ease-out;
}

/* Keyframes: slide in from left */
@keyframes slideInForm {
    from {
        opacity: 0;
        transform: translateX(-50%);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}


    .login-form h2 {
        font-size: 28px;
        font-weight: bold;
    }

    .login-form p {
        font-size: 16px;
        color: #444;
        margin-bottom: 30px;
    }

    .login-form label {
        font-weight: 500;
        margin-top: 10px;
    }

    .login-form input[type="email"],
    .login-form input[type="password"] {
        width: 100%;
        padding: 10px 14px;
        margin: 8px 0 15px;
        border-radius: 8px;
        border: 1px solid #bbb;
    }

    .login-form .form-check {
        margin-bottom: 20px;
    }

    .login-form button {
        width: 100%;
        padding: 12px;
        background-color:  #266905 ;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
    }

    .login-form a {
        font-size: 14px;
        color: #2e7d32;
        text-decoration: none;
    }

    .login-form .signup {
        margin-top: 30px;
        text-align: center;

    }

    .login-form .signup a {
        color: #1e88e5;
        font-weight: bold;
      
    }

.login-image {
    flex: 1;
    padding: 40px;
    display: flex;
    justify-content: center;
    align-items: center;
    animation: slideIn 1s ease-out;
}

.login-image img {
    max-width: 100%;
    height: auto;
}

/* Sliding from right to left */
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(100%);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@media (max-width: 768px) {
    .login-box {
        flex-direction: column;
    }

    .login-image {
        padding: 20px;
    }
}


</style>

<div class="login-container">
    <div class="login-box">
        <!-- Form -->
        <div class="login-form">
            <h2>{{ __('Welcome back!') }}</h2>
            <p>{{ __('Enter your Credentials to access your account') }}</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email">{{ __('Email address') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
                    @error('email')
                        <span class="text-danger d-block">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password">{{ __('Password') }}</label>
                    <div class="d-flex justify-content-between">
                    </div>
                    <input id="password" type="password" name="password" required>
                    @error('password')
                        <span class="text-danger d-block">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                  <a  href="{{ route('password.request') }}">{{ __('forgot password') }}</a>

                <!-- Remember Me -->
                <div class="form-check">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember">
                        {{ __('Remember for 30 days') }}
                    </label>
                </div>

                <!-- Submit -->
                <button type="submit">
                    {{ __('Login') }}
                </button>
            </form>

            <!-- Sign Up -->
            <div class="signup">
                {{ __("Don't have an account?") }}
                <a href="{{ route('register') }}">{{ __('Sign Up') }}</a>
            </div>
        </div>

              <!-- Right: Image Section -->
        <div class="login-image">
            <img src="{{ asset('images/1663257744-what-is-organic-food.jpeg') }}" alt="Farm illustration">
        </div>
    </div>
</div>

    </div>
</div>
@endsection
