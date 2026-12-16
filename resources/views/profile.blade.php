<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsenal | Account Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --ink:#edf5ff; --muted:#9badc6; --panel:rgba(14,25,42,.9); --line:rgba(118,147,188,.3); --red:#ff5d3a; --blue:#1ea7ff; }
        * { box-sizing:border-box; }
        body { min-height:100vh; margin:0; color:var(--ink); font-family:'Inter',sans-serif; background:radial-gradient(circle at 12% 10%,rgba(255,93,58,.15),transparent 25%),linear-gradient(135deg,#040a14,#0c172a 60%,#101f35); }
        .profile-shell { max-width:1180px; margin:auto; padding:2rem 1.25rem 4rem; }
        .topbar { display:flex; align-items:center; justify-content:space-between; gap:1rem; margin-bottom:2.5rem; }
        .brand { color:#fff; font-size:1.2rem; font-weight:900; letter-spacing:.15rem; text-decoration:none; }
        .back-link { color:var(--muted); text-decoration:none; font-size:.78rem; font-weight:800; letter-spacing:.08rem; text-transform:uppercase; }
        .back-link:hover { color:#fff; }
        .eyebrow { color:var(--red); font-size:.72rem; font-weight:900; letter-spacing:.16rem; text-transform:uppercase; }
        .page-title { color:#fff; font-size:clamp(2rem,4vw,3.4rem); font-weight:900; letter-spacing:-.07em; margin:.45rem 0 .7rem; }
        .page-copy { color:var(--muted); max-width:620px; }
        .layout { display:grid; grid-template-columns:300px 1fr; gap:1.25rem; margin-top:2rem; }
        .panel { background:var(--panel); border:1px solid var(--line); border-radius:20px; box-shadow:0 24px 55px rgba(0,0,0,.2); }
        .identity { padding:1.5rem; position:relative; overflow:hidden; }
        .identity::before { content:""; position:absolute; width:180px; height:180px; right:-85px; top:-80px; border-radius:50%; background:rgba(30,167,255,.13); }
        .avatar { width:112px; height:112px; border-radius:50%; object-fit:cover; border:3px solid rgba(255,93,58,.8); box-shadow:0 0 0 7px rgba(255,93,58,.1); }
        .avatar-fallback { display:flex; align-items:center; justify-content:center; background:linear-gradient(135deg,#183b61,#102239); color:#7cd5ff; font-size:2.8rem; font-weight:900; }
        .identity-name { color:#fff; font-size:1.2rem; font-weight:900; margin-top:1.25rem; }
        .identity-email { color:var(--muted); font-size:.8rem; overflow-wrap:anywhere; }
        .status-pill { display:inline-flex; align-items:center; gap:.4rem; margin-top:1rem; padding:.4rem .7rem; border:1px solid rgba(52,211,153,.35); border-radius:999px; color:#6ee7b7; background:rgba(16,185,129,.1); font-size:.7rem; font-weight:800; text-transform:uppercase; }
        .account-links { border-top:1px solid var(--line); margin-top:1.5rem; padding-top:1rem; }
        .account-link { display:flex; align-items:center; gap:.7rem; color:var(--muted); padding:.7rem 0; text-decoration:none; font-size:.82rem; font-weight:700; }
        .account-link:hover { color:#fff; }
        .account-link i { width:1.2rem; color:var(--blue); }
        .form-panel { padding:1.75rem; }
        .section-heading { color:#fff; font-size:1.1rem; font-weight:900; margin:0; }
        .section-copy { color:var(--muted); font-size:.8rem; margin:.35rem 0 1.4rem; }
        .form-label { color:#cbd9ea; font-size:.76rem; font-weight:800; letter-spacing:.04rem; text-transform:uppercase; }
        .form-control { min-height:48px; color:#fff; background:rgba(4,11,23,.86); border:1px solid var(--line); border-radius:10px; }
        .form-control:focus { color:#fff; background:rgba(4,11,23,.95); border-color:var(--red); box-shadow:0 0 0 .2rem rgba(255,93,58,.12); }
        .form-control.is-invalid { border-color:#ff6b75; }
        .field-error { display:block; margin:.35rem 0 0; color:#ff858d; font-size:.8rem; }
        .form-control::file-selector-button { color:#dbe7f5; background:#172a43; border:0; margin:-.375rem .75rem -.375rem -.75rem; padding:.75rem; }
        .divider { border-top:1px solid var(--line); margin:1.75rem 0; }
        .save-button { min-height:50px; border:0; border-radius:11px; padding:0 1.5rem; color:#fff; background:linear-gradient(90deg,var(--red),#f7342d); font-weight:900; box-shadow:0 12px 25px rgba(255,93,58,.22); }
        .cancel-button { min-height:50px; border:1px solid var(--line); border-radius:11px; padding:0 1.5rem; color:var(--muted); background:transparent; font-weight:800; text-decoration:none; display:inline-flex; align-items:center; }
        .cancel-button:hover { color:#fff; border-color:#fff; }
        .alert { border-radius:11px; }
        @media (max-width:767px) { .layout { grid-template-columns:1fr; } .topbar { margin-bottom:1.75rem; } .form-panel { padding:1.25rem; } }
    </style>
</head>
<body>
    <main class="profile-shell">
        <div class="topbar"><a href="{{ route('home') }}" class="brand"><i class="fa-solid fa-crosshairs me-2 text-danger"></i>ARSENAL</a><a href="{{ route('home') }}" class="back-link"><i class="fa-solid fa-arrow-left me-2"></i>Back to store</a></div>
        <div class="eyebrow">Account command center</div>
        <h1 class="page-title">Your profile, your Arsenal.</h1>
        <p class="page-copy">Keep your identity, contact details, and account security ready for your next deployment.</p>

        <div class="layout">
            <aside class="panel identity">
                <div class="text-center">
                    @if (auth()->user()->avatar)
                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }} avatar" class="avatar">
                    @else
                        <div class="avatar avatar-fallback mx-auto">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    @endif
                    <div class="identity-name">{{ auth()->user()->name }}</div>
                    <div class="identity-email">{{ auth()->user()->email }}</div>
                    <div class="status-pill"><i class="fa-solid fa-circle-check"></i> Arsenal member</div>
                </div>
                <div class="account-links">
                    <a href="{{ route('cart') }}" class="account-link"><i class="fa-solid fa-bag-shopping"></i>Cart</a>
                    <a href="{{ route('wishlist') }}" class="account-link"><i class="fa-solid fa-heart"></i>Wishlist</a>
                    <a href="{{ route('support') }}" class="account-link"><i class="fa-solid fa-headset"></i>Get support</a>
                </div>
            </aside>

            <section class="panel form-panel">
                @if (session('status')) <div class="alert alert-success border-0 bg-success bg-opacity-25 text-white"><i class="fa-solid fa-circle-check me-2"></i>{{ session('status') }}</div> @endif
                <h2 class="section-heading">Personal details</h2>
                <p class="section-copy">This information is used for account communication and delivery updates.</p>
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" novalidate>
                    @csrf
                    <div class="mb-4"><label class="form-label" for="avatar">Profile picture</label><input id="avatar" type="file" name="avatar" class="form-control @error('avatar') is-invalid @enderror" accept="image/*" aria-invalid="@error('avatar') true @else false @enderror">@error('avatar') <small class="field-error">{{ $message }}</small> @enderror<div class="form-text text-secondary">JPG, PNG, or WebP. Maximum 2 MB.</div></div>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label" for="name">Full name</label><input id="name" type="text" name="name" value="{{ old('name', auth()->user()->name) }}" class="form-control @error('name') is-invalid @enderror" minlength="2" maxlength="255" aria-invalid="@error('name') true @else false @enderror">@error('name') <small class="field-error">{{ $message }}</small> @enderror</div>
                        <div class="col-md-6"><label class="form-label" for="phone">Phone number</label><input id="phone" type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="form-control @error('phone') is-invalid @enderror" placeholder="Optional" aria-invalid="@error('phone') true @else false @enderror">@error('phone') <small class="field-error">{{ $message }}</small> @enderror</div>
                        <div class="col-12"><label class="form-label" for="email">Email address</label><input id="email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="form-control @error('email') is-invalid @enderror" maxlength="255" aria-invalid="@error('email') true @else false @enderror">@error('email') <small class="field-error">{{ $message }}</small> @enderror</div>
                    </div>
                    <div class="divider"></div>
                    <h2 class="section-heading">Account security</h2>
                    <p class="section-copy">Leave these fields blank to keep your current password. New passwords must be 8–16 characters and include at least one number and one special character.</p>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label" for="password">New password</label><input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Enter a new password" minlength="8" maxlength="16" pattern="(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,16}" aria-invalid="@error('password') true @else false @enderror">@error('password') <small class="field-error">{{ $message }}</small> @enderror</div>
                        <div class="col-md-6"><label class="form-label" for="password_confirmation">Confirm password</label><input id="password_confirmation" type="password" name="password_confirmation" class="form-control" placeholder="Repeat new password" minlength="8" maxlength="16"></div>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4 flex-wrap"><a href="{{ route('home') }}" class="cancel-button">Cancel</a><button type="submit" class="save-button"><i class="fa-solid fa-floppy-disk me-2"></i>Save changes</button></div>
                </form>
            </section>
        </div>
    </main>
</body>
</html>
