
@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .jtAJHOc7mn7b4IKRO59D {
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: calc(100vh - 80px);
        padding: 20px;
        background: #f5f7fb;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    }

    .YajDCE_nRj_FDIevNpsd {
        background-color: #ffffff;
        border-radius: 28px;
        box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.08), 0 1px 2px rgba(0, 0, 0, 0.02);
        max-width: 1120px;
        width: 100%;
        overflow: hidden;
    }

    ._Ybd3WwuTVljUT4vEaM3 {
        display: flex;
        flex-wrap: wrap;
    }

    /* Left Image Section - Full Bleed Canvas */
    ._SmdlCf6eUKB_V9S5IDj {
        flex: 1.2;
        min-width: 320px;
        background: #0f172a; /* Dark backdrop matching your CareSync logo asset */
        display: flex;
        align-items: stretch;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    /* CareSync Image Display */
    .Zbcg0Bjzm_C_64FAwnE3 {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    /* Right Form Section */
    .t6gkcSf0Bt4MLItXvDJ_ {
        flex: 1;
        padding: 4rem 3rem;
        background: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .q1oXbofRCOhVhOSB8tiU {
        font-size: 1.85rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        letter-spacing: -0.5px;
        color: #0f172a;
    }

    .page-description {
        font-size: 0.925rem;
        color: #475569;
        line-height: 1.5;
        margin-bottom: 2rem;
    }

    /* Form Elements */
    form div {
        margin-bottom: 0;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #1e293b;
    }

    input:not([type="checkbox"]) {
        width: 100%;
        padding: 0.85rem 1rem;
        font-size: 0.95rem;
        font-family: inherit;
        border: 1.5px solid #e2e8f0;
        border-radius: 16px;
        background-color: #fff;
        transition: all 0.2s ease;
        outline: none;
        color: #0f172a;
    }

    input:not([type="checkbox"]):focus {
        border-color: rgba(8, 145, 178, 1);
        box-shadow: 0 0 0 3px rgba(8, 145, 178, 0.15);
    }

    input:not([type="checkbox"])::placeholder {
        color: #94a3b8;
        font-weight: 400;
    }

    /* Links / Back button */
    .back-to-login {
        margin-top: 1.5rem;
        text-align: center;
    }

    a {
        color: rgba(8, 145, 178, 1);
        text-decoration: none;
        font-weight: 600;
        font-size: 0.875rem;
        transition: color 0.2s;
    }

    a:hover {
        color: #0e7490;
        text-decoration: underline;
    }

    /* Premium Action Button with custom Teal color */
    .login-btn {
        --tw-bg-opacity: 1;
        background-color: rgba(8, 145, 178, var(--tw-bg-opacity));
        color: white;
        font-weight: 700;
        font-size: 0.95rem;
        padding: 0.85rem 0;
        border: none;
        border-radius: 40px;
        cursor: pointer;
        transition: all 0.25s ease;
        font-family: inherit;
        letter-spacing: 0.3px;
        width: 100%;
        margin-top: 0.5rem;
    }

    .login-btn:hover {
        --tw-bg-opacity: 0.9;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(8, 145, 178, 0.25);
    }

    /* Alerts and Errors */
    .auth-session-status {
        background-color: #f0fdf4;
        border-left: 4px solid #22c55e;
        color: #15803d;
        padding: 0.75rem 1rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        font-size: 0.85rem;
        font-weight: 500;
    }

    .input-error {
        color: #ef4444;
        font-size: 0.75rem;
        margin-top: 0.35rem;
        display: block;
    }

    /* Responsive Design Adjustments */
    @media (max-width: 780px) {
        ._Ybd3WwuTVljUT4vEaM3 {
            flex-direction: column;
        }
        ._SmdlCf6eUKB_V9S5IDj {
            height: 300px;
            min-width: 100%;
        }
        .t6gkcSf0Bt4MLItXvDJ_ {
            padding: 2.5rem 1.8rem;
        }
        .q1oXbofRCOhVhOSB8tiU {
            font-size: 1.6rem;
        }
    }

    @media (max-width: 480px) {
        ._SmdlCf6eUKB_V9S5IDj {
            height: 220px;
        }
        .t6gkcSf0Bt4MLItXvDJ_ {
            padding: 2rem 1.25rem;
        }
        .login-btn {
            padding: 0.75rem 0;
        }
    }
</style>

<main class="jtAJHOc7mn7b4IKRO59D">
    <div class="YajDCE_nRj_FDIevNpsd">
        <div class="_Ybd3WwuTVljUT4vEaM3">

            <div class="_SmdlCf6eUKB_V9S5IDj">
                <img class="Zbcg0Bjzm_C_64FAwnE3"
                     src="{{ asset('src/images/logo/forget-pass-image.png') }}"
                     alt="CareSync Health Platform">
            </div>

            <div class="t6gkcSf0Bt4MLItXvDJ_">

                <h2 class="q1oXbofRCOhVhOSB8tiU">
                    Reset Password
                </h2>

                <p class="page-description">
                    {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
                </p>

                @if (session('status'))
                    <div class="auth-session-status">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email"
                               name="email"
                               id="email"
                               value="{{ old('email') }}"
                               placeholder="name@company.com"
                               required
                               autofocus
                               autocomplete="username">
                        @error('email')
                            <span class="input-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="login-btn">
                        {{ __('Email Password Reset Link') }}
                    </button>

                    <div class="back-to-login">
                        <a href="{{ route('login') }}">
                            &larr; Back to login
                        </a>
                    </div>

                </form>
            </div>

        </div>
    </div>
</main>

@endsection

