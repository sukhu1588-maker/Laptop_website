<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsenal | Register</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #090d1b 0%, #0e1e32 45%, #101a2d 100%);
            color: #e5edf8;
            overflow: hidden;
        }
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: radial-gradient(circle at 75% 20%, rgba(255, 81, 47, 0.15), transparent 22%),
                        radial-gradient(circle at 20% 60%, rgba(41, 113, 255, 0.2), transparent 28%);
            pointer-events: none;
        }
        .auth-shell {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            align-items: center;
            gap: 3rem;
            padding: 2rem 4rem;
        }
        .brand-panel {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 540px;
        }
        .brand-box {
            width: min(100%, 430px);
            text-align: center;
            padding: 2rem 1.5rem;
            border: 3px solid #1ea7ff;
            border-radius: 18px;
            background: rgba(8, 12, 22, 0.6);
            box-shadow: 0 0 35px rgba(30, 167, 255, 0.2);
        }
        .brand-box svg {
            width: 210px;
            height: 210px;
            filter: drop-shadow(0 0 16px rgba(255, 74, 49, 0.4));
        }
        .brand-name {
            margin-top: 1rem;
            font-size: clamp(2.2rem, 4vw, 4rem);
            line-height: 1;
            font-weight: 900;
            letter-spacing: 0.08em;
            color: #fff;
            text-transform: uppercase;
            text-shadow: 0 0 12px rgba(255, 76, 53, 0.4);
            display: block;
        }
        .brand-sub {
            margin-top: 0.5rem;
            font-size: 0.82rem;
            letter-spacing: 0.42rem;
            text-transform: uppercase;
            color: rgba(203, 213, 225, 0.9);
        }
        .auth-card {
            max-width: 540px;
            width: 100%;
            justify-self: center;
            background: rgba(13, 22, 36, 0.88);
            border: 1px solid rgba(62, 87, 121, 0.8);
            border-radius: 22px;
            padding: 2.5rem 2.3rem 2.1rem;
            backdrop-filter: blur(8px);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.35);
        }
        .auth-heading {
            margin: 0 0 1.9rem;
            text-align: center;
            font-size: clamp(2rem, 3vw, 3rem);
            font-weight: 900;
            letter-spacing: -0.05em;
            color: #f8fbff;
            text-transform: uppercase;
        }
        .auth-heading span {
            display: block;
            font-size: 0.95rem;
            letter-spacing: 0.18rem;
            font-weight: 700;
            color: rgba(203, 213, 225, 0.8);
            text-transform: none;
            margin-top: 0.55rem;
        }
        .form-label {
            display: block;
            color: rgba(203, 213, 225, 0.9);
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.08rem;
            text-transform: uppercase;
            margin-bottom: 0.7rem;
        }
        .auth-input {
            width: 100%;
            background: rgba(13, 24, 34, 0.9);
            border: 1px solid rgba(116, 138, 164, 0.45);
            border-radius: 12px;
            padding: 0.95rem 1rem;
            color: #f8fbff;
            margin-bottom: 1.2rem;
            transition: all 0.2s ease;
        }
        .auth-input::placeholder { color: rgba(148, 163, 184, 0.8); }
        .auth-input:focus {
            outline: none;
            border-color: #ff5e3a;
            box-shadow: 0 0 0 3px rgba(255, 94, 58, 0.18);
        }
        .auth-input.is-invalid { border-color: #ff6b75; }
        .field-error { display: block; margin: -.85rem 0 1rem; color: #ff858d; font-size: .82rem; }
        .terms-row {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.4rem;
            color: rgba(203, 213, 225, 0.85);
            font-size: 0.8rem;
        }
        .terms-row input {
            width: 18px;
            height: 18px;
            accent-color: #ff5e3a;
        }
        .primary-btn {
            width: 100%;
            border: none;
            border-radius: 14px;
            background: linear-gradient(90deg, #ff6d43 0%, #ff4d2d 100%);
            color: white;
            font-size: 1.1rem;
            font-weight: 800;
            letter-spacing: 0.08rem;
            text-transform: uppercase;
            padding: 0.9rem 1.2rem;
            box-shadow: 0 12px 24px rgba(255, 93, 53, 0.28);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .primary-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 16px 30px rgba(255, 93, 53, 0.36);
        }
        .divider {
            position: relative;
            text-align: center;
            color: rgba(148, 163, 184, 0.8);
            margin: 1.5rem 0 1.3rem;
            font-size: 0.8rem;
            letter-spacing: 0.2rem;
            text-transform: uppercase;
        }
        .divider::before {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            top: 50%;
            height: 1px;
            background: rgba(148, 163, 184, 0.15);
        }
        .divider span {
            position: relative;
            background: rgba(13, 22, 36, 0.88);
            padding: 0 0.9rem;
        }
        .switch-link {
            text-align: center;
            color: rgba(203, 213, 225, 0.88);
            font-size: 0.85rem;
            letter-spacing: 0.08rem;
            text-transform: uppercase;
        }
        .switch-link a {
            color: #44bbff;
            font-weight: 800;
            text-decoration: none;
        }
        @media (max-width: 900px) {
            body { overflow: auto; }
            .auth-shell {
                grid-template-columns: 1fr;
                padding: 2rem 1.2rem;
            }
            .brand-panel { min-height: auto; }
            .brand-box { width: min(100%, 370px); }
            .auth-card { max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="auth-shell">
        <div class="brand-panel">
            <div class="brand-box">
                @include('partials.arsenal-logo')
                <div class="brand-name">GAME LAP</div>
                <div class="brand-sub">ARMORY</div>
            </div>
        </div>

        <div class="auth-card">
            <h1 class="auth-heading">Create account <span>Secure access to the arsenal</span></h1>

            <form action="/register" method="POST" novalidate>
                @csrf
                <label class="form-label" for="register-name">Full Name</label>
                <input id="register-name" class="auth-input @error('name') is-invalid @enderror" type="text" name="name" value="{{ old('name') }}" placeholder="John Gamer" minlength="2" maxlength="255" aria-invalid="@error('name') true @else false @enderror" @error('name') aria-describedby="register-name-error" @enderror>
                @error('name') <small class="field-error" id="register-name-error">{{ $message }}</small> @enderror

                <label class="form-label" for="register-email">Email Address</label>
                <input id="register-email" class="auth-input @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" maxlength="255" placeholder="name@example.com" aria-invalid="@error('email') true @else false @enderror" @error('email') aria-describedby="register-email-error" @enderror>
                @error('email') <small class="field-error" id="register-email-error">{{ $message }}</small> @enderror

                <label class="form-label" for="register-password">Password</label>
                <input id="register-password" class="auth-input @error('password') is-invalid @enderror" type="password" name="password" placeholder="••••••••••••••" minlength="8" maxlength="16" pattern="(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,16}" aria-invalid="@error('password') true @else false @enderror" @error('password') aria-describedby="register-password-error" @enderror>
                @error('password') <small class="field-error" id="register-password-error">{{ $message }}</small> @enderror
                <small style="display: block; margin-top: -0.8rem; margin-bottom: 1rem; color: rgba(203, 213, 225, 0.75);">8–16 characters, including at least one number and one special character.</small>

                <label class="terms-row" for="register-terms">
                    <input id="register-terms" type="checkbox" name="terms" value="1" @checked(old('terms'))>
                    <span>I agree to the terms and conditions</span>
                </label>
                @error('terms') <small class="field-error">{{ $message }}</small> @enderror

                <button class="primary-btn" type="submit">Create Account</button>

                <div class="divider"><span>Or</span></div>

                <div class="switch-link">
                    @guest
                        Already have an account? <a href="/login">Sign in</a>
                    @endguest
                    @auth
                        You are signed in. <a href="{{ route('profile.edit') }}">Manage profile</a>
                    @endauth
                </div>
            </form>
        </div>
    </div>
</body>
</html>
