@extends('layouts.app')

@section('title', 'Register')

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
        padding: 3.5rem 3rem;
        background: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .q1oXbofRCOhVhOSB8tiU {
        font-size: 1.85rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        letter-spacing: -0.5px;
        color: #0f172a;
    }

    /* Form Elements */
    form div {
        margin-bottom: 0;
    }

    .form-group {
        margin-bottom: 1.15rem;
    }

    label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 0.4rem;
        color: #1e293b;
    }

    input:not([type="checkbox"]) {
        width: 100%;
        padding: 0.8rem 1rem;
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

    /* Links */
    a {
        color: rgba(8, 145, 178, 1);
        text-decoration: none;
        font-weight: 600;
        font-size: 0.875rem;
        transition: color 0.2s;
    }

    a:hover {
        color: #0e7490; /* Darker cyan tone for hover state */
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
        margin-top: 1.25rem;
    }

    .login-btn:hover {
        --tw-bg-opacity: 0.9;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(8, 145, 178, 0.25);
    }

    .input-error {
        color: #ef4444;
        font-size: 0.75rem;
        margin-top: 0.35rem;
        display: block;
    }

    /* Account Redirection footer text */
    .register-text {
        margin-top: 1.5rem;
        text-align: center;
        font-size: 0.9rem;
        color: #475569;
    }

    .register-text a {
        font-weight: 700;
        margin-left: 0.25rem;
    }

    /* Responsive Design Adjustments */
    @media (max-width: 780px) {
        ._Ybd3WwuTVljUT4vEaM3 {
            flex-direction: column;
        }
        ._SmdlCf6eUKB_V9S5IDj {
            height: 260px;
            min-width: 100%;
        }
        .t6gkcSf0Bt4MLItXvDJ_ {
            padding: 2.5rem 1.8rem;
        }
        .q1oXbofRCOhVhOSB8tiU {
            font-size: 1.6rem;
            margin-bottom: 1.25rem;
        }
    }

    @media (max-width: 480px) {
        ._SmdlCf6eUKB_V9S5IDj {
            height: 200px;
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
                     src="{{ asset('src/images/logo/background-image1.png') }}"
                     alt="CareSync Health Platform">
            </div>

            <div class="t6gkcSf0Bt4MLItXvDJ_">

                <h2 class="q1oXbofRCOhVhOSB8tiU">
                    Create your account
                </h2>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text"
                               name="name"
                               id="name"
                               value="{{ old('name') }}"
                               placeholder="John Doe"
                               required
                               autofocus
                               autocomplete="name">
                        @error('name')
                            <span class="input-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email"
                               name="email"
                               id="email"
                               value="{{ old('email') }}"
                               placeholder="name@company.com"
                               required
                               autocomplete="username">
                        @error('email')
                            <span class="input-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password"
                               name="password"
                               id="password"
                               placeholder="••••••••"
                               required
                               autocomplete="new-password">
                        @error('password')
                            <span class="input-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Confirm Password</label>
                        <input type="password"
                               name="password_confirmation"
                               id="password_confirmation"
                               placeholder="••••••••"
                               required
                               autocomplete="new-password">
                        @error('password_confirmation')
                            <span class="input-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="login-btn">
                        Register Account
                    </button>

                    <div class="register-text">
                        Already registered?
                        <a href="{{ route('login') }}">
                            Sign In
                        </a>
                    </div>

                </form>
            </div>

        </div>
    </div>
</main>

@endsection
