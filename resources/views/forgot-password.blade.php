<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsenal | Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #090d1b 0%, #0e1e32 45%, #101a2d 100%);
            color: #e5edf8;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .auth-card {
            width: 100%;
            max-width: 480px;
            background: rgba(13, 22, 36, 0.88);
            border: 1px solid rgba(62, 87, 121, 0.8);
            border-radius: 22px;
            padding: 2.2rem;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.35);
        }
        .auth-heading {
            margin: 0 0 1rem;
            font-size: 1.8rem;
            font-weight: 800;
            text-transform: uppercase;
        }
        .form-label {
            display: block;
            color: rgba(203, 213, 225, 0.9);
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.08rem;
            text-transform: uppercase;
            margin-bottom: 0.6rem;
        }
        .auth-input {
            width: 100%;
            background: rgba(13, 24, 34, 0.9);
            border: 1px solid rgba(116, 138, 164, 0.45);
            border-radius: 12px;
            padding: 0.95rem 1rem;
            color: #f8fbff;
            margin-bottom: 1rem;
        }
        .auth-input:focus {
            outline: none;
            border-color: #ff5e3a;
            box-shadow: 0 0 0 3px rgba(255, 94, 58, 0.18);
        }
        .auth-input.is-invalid { border-color: #ff6b75; }
        .field-error { display: block; margin: -.85rem 0 1rem; color: #ff858d; font-size: .82rem; }
        .primary-btn {
            width: 100%;
            border: none;
            border-radius: 14px;
            background: linear-gradient(90deg, #ff6d43 0%, #ff4d2d 100%);
            color: white;
            font-size: 1rem;
            font-weight: 800;
            letter-spacing: 0.08rem;
            text-transform: uppercase;
            padding: 0.9rem 1.2rem;
        }
        .link-row {
            margin-top: 1rem;
            text-align: center;
            color: rgba(203, 213, 225, 0.8);
        }
        .link-row a {
            color: #49beff;
            font-weight: 700;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <h1 class="auth-heading">{{ isset($token) ? 'Choose a New Password' : 'Reset Password' }}</h1>
        <p style="color: rgba(203, 213, 225, 0.8); margin-bottom: 1.2rem;">{{ isset($token) ? 'Enter a new password to finish resetting your account.' : 'Enter your email and we will send you a password reset link.' }}</p>

        @if (session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif

        @if (isset($token))
        <form action="{{ route('password.update') }}" method="POST" novalidate>
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <p class="form-label">Email Address</p>
            <input class="auth-input @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email', $email) }}" maxlength="255" required aria-invalid="@error('email') true @else false @enderror" @error('email') aria-describedby="reset-email-error" @enderror>
            @error('email') <small class="field-error" id="reset-email-error">{{ $message }}</small> @enderror

            <label class="form-label" for="reset-password">New Password</label>
            <input id="reset-password" class="auth-input @error('password') is-invalid @enderror" type="password" name="password" placeholder="Enter new password" minlength="8" maxlength="16" pattern="(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,16}" title="Use 8–16 characters, including at least one number and one special character." aria-invalid="@error('password') true @else false @enderror" @error('password') aria-describedby="reset-password-error" @enderror>
            @error('password') <small class="field-error" id="reset-password-error">{{ $message }}</small> @enderror
            <small style="display: block; margin-top: -0.8rem; margin-bottom: 1rem; color: rgba(203, 213, 225, 0.75);">8–16 characters, including at least one number and one special character.</small>

            <label class="form-label" for="reset-password-confirmation">Confirm Password</label>
            <input id="reset-password-confirmation" class="auth-input @error('password') is-invalid @enderror" type="password" name="password_confirmation" placeholder="Confirm new password" minlength="8" maxlength="16" aria-invalid="@error('password') true @else false @enderror" @error('password') aria-describedby="reset-password-error" @enderror>

            <button class="primary-btn" type="submit">Save New Password</button>
        </form>
        @else
        <form action="{{ route('password.email') }}" method="POST" novalidate>
            @csrf
            <label class="form-label" for="reset-email">Email Address</label>
            <input id="reset-email" class="auth-input @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" maxlength="255" placeholder="name@example.com" required aria-invalid="@error('email') true @else false @enderror" @error('email') aria-describedby="reset-email-error" @enderror>
            @error('email') <small class="field-error" id="reset-email-error">{{ $message }}</small> @enderror

            <button class="primary-btn" type="submit">Email Reset Link</button>
        </form>
        @endif

        <div class="link-row">
            <a href="{{ route('login') }}">Back to login</a>
        </div>
    </div>
</body>
</html>
