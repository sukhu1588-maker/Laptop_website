@extends('layouts.master')

@section('title', 'Arsenal | Support')

@section('content')
<style>
        body {
            background: linear-gradient(135deg, #010306 0%, #1a0f2e 100%);
            font-family: 'Inter', sans-serif;
            color: #e2e8f0;
        }
        @keyframes popIn {
            from { opacity: 0; transform: scale(0.8); }
            to { opacity: 1; transform: scale(1); }
        }
        .support-card {
            background: rgba(30, 41, 59, 0.95);
            border: 2px solid rgba(148, 163, 184, 0.2);
            border-radius: 15px;
            transition: all 0.4s ease;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            animation: popIn 0.6s ease;
        }
        .support-card:nth-child(1) { animation-delay: 0.1s; }
        .support-card:nth-child(2) { animation-delay: 0.2s; }
        .support-card:nth-child(3) { animation-delay: 0.3s; }
        .support-card:nth-child(4) { animation-delay: 0.4s; }
        .support-card:hover {
            border-color: rgba(220, 38, 38, 0.5);
            box-shadow: 0 15px 50px rgba(220, 38, 38, 0.2), 0 0 40px rgba(220, 38, 38, 0.1);
            transform: translateY(-8px);
        }
        .support-page {
            position: relative;
            overflow: hidden;
        }
        .support-page::before {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            right: -180px;
            top: 100px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(30, 167, 255, .16), transparent 68%);
            pointer-events: none;
        }
        .support-kicker {
            color: var(--red);
            font-size: .72rem;
            font-weight: 900;
            letter-spacing: .16rem;
            text-transform: uppercase;
        }
        .support-form-card {
            background: linear-gradient(145deg, rgba(15, 25, 40, .96), rgba(8, 15, 27, .94));
            border: 1px solid rgba(118, 147, 188, .38);
            border-radius: 22px;
            box-shadow: 0 22px 55px rgba(0, 0, 0, .24);
        }
        .support-form-card .form-control,
        .support-form-card .form-select {
            background: rgba(5, 12, 24, .88);
            border: 1px solid rgba(118, 147, 188, .38);
            border-radius: 10px;
            color: #edf5ff;
            min-height: 48px;
        }
        .support-form-card textarea.form-control { min-height: 130px; }
        .support-form-card .form-control::placeholder { color: #8292aa; }
        .support-form-card .form-control:focus,
        .support-form-card .form-select:focus {
            border-color: var(--red);
            box-shadow: 0 0 0 .2rem rgba(255, 93, 58, .14);
        }
        .form-label { color: #dbe7f5; font-size: .82rem; font-weight: 800; }
        .priority-option {
            display: flex;
            align-items: center;
            gap: .55rem;
            min-height: 48px;
            padding: .65rem .8rem;
            border: 1px solid rgba(118, 147, 188, .3);
            border-radius: 10px;
            color: #b8c7da;
            font-size: .8rem;
        }
        .priority-option:has(input:checked) { border-color: var(--red); color: #fff; background: rgba(255, 93, 58, .1); }
        .support-submit {
            border: 0;
            border-radius: 12px;
            background: linear-gradient(90deg, var(--red), var(--red-dark));
            box-shadow: 0 12px 25px rgba(255, 93, 58, .25);
            color: white;
            font-weight: 900;
            letter-spacing: .08rem;
            min-height: 52px;
            text-transform: uppercase;
        }
        .support-side-note {
            background: rgba(12, 22, 37, .76);
            border: 1px solid rgba(118, 147, 188, .28);
            border-radius: 16px;
            padding: 1rem;
        }
    </style>
    <div class="support-page">
    <div class="container py-5">
        <div class="text-center mb-5 card-animate">
            <div class="support-kicker mb-3">Arsenal command desk</div>
            <h1 class="text-white fw-bold display-4 mb-3">24/7 Customer Support</h1>
            <p class="text-secondary lead">We're here to help you with any questions or issues.</p>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-6 col-lg-3">
                <div class="support-card p-4 text-center">
                    <div class="display-5 mb-3"><i class="fa-solid fa-phone"></i></div>
                    <h5 class="text-white fw-bold">Call Us</h5>
                    <p class="text-secondary small">+1 (800) 123-4567</p>
                    <p class="text-secondary small">Mon-Sun: 9 AM - 9 PM EST</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="support-card p-4 text-center">
                    <div class="display-5 mb-3"><i class="fa-solid fa-envelope"></i></div>
                    <h5 class="text-white fw-bold">Email</h5>
                    <p class="text-secondary small">support@arsenal.com</p>
                    <p class="text-secondary small">Response in 2 hours</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="support-card p-4 text-center">
                    <div class="display-5 mb-3"><i class="fa-solid fa-comments"></i></div>
                    <h5 class="text-white fw-bold">Live Chat</h5>
                    <p class="text-secondary small">Available 24/7</p>
                    <p class="text-secondary small">Instant assistance</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="support-card p-4 text-center">
                    <div class="display-5 mb-3"><i class="fa-solid fa-circle-question"></i></div>
                    <h5 class="text-white fw-bold">FAQ</h5>
                    <p class="text-secondary small">Common questions</p>
                    <p class="text-secondary small">Instant answers</p>
                </div>
            </div>
        </div>

        <div class="row g-4 align-items-start">
            <div class="col-lg-8">
                <div class="support-form-card p-4 p-lg-5 card-animate">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
                        <div><div class="support-kicker mb-2">Open a ticket</div><h2 class="text-white fw-bold mb-1">Tell us what happened</h2><p class="text-secondary mb-0">A support specialist will reply to your email.</p></div>
                        <span class="badge text-bg-success"><i class="fa-solid fa-circle me-1"></i> Online</span>
                    </div>
                    <div id="supportSuccess" class="alert alert-success d-none" role="status">Your support request has been received. We will contact you shortly.</div>
                    <form id="supportForm">
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label" for="supportName">Full name</label><input id="supportName" type="text" class="form-control" placeholder="Your name" required></div>
                            <div class="col-md-6"><label class="form-label" for="supportEmail">Email address</label><input id="supportEmail" type="email" class="form-control" placeholder="you@example.com" required></div>
                            <div class="col-md-6"><label class="form-label" for="supportTopic">What do you need help with?</label><select id="supportTopic" class="form-select" required><option value="">Choose a topic</option><option>Order and delivery</option><option>Payment or Razorpay</option><option>Warranty and repair</option><option>Returns and refunds</option><option>Product setup</option><option>Account and wishlist</option></select></div>
                            <div class="col-md-6"><label class="form-label" for="supportLaptop">Laptop model</label><select id="supportLaptop" class="form-select"><option value="">Select a model (optional)</option><option>ROG Strix Scar 18</option><option>Razer Blade 16</option><option>Alienware m18</option><option>ASUS TUF Gaming A15</option><option>MSI Stealth 14</option><option>Lenovo Legion 5 Pro</option><option>AORUS 17X</option><option>HP Omen 17</option><option>Predator Helios 16</option><option>Zenbook Pro 16</option><option>Surface Laptop Studio</option><option>Dell XPS 17</option><option>ASUS Zenbook Duo</option><option>GIGABYTE Aero 16</option><option>Acer Predator Triton 17</option><option>Razer Blade 14</option><option>Lenovo Yoga Pro 7</option><option>Acer Nitro 5</option><option>ASUS Vivobook S 16</option><option>PC Specialist Vortex</option><option>MSI GP66</option><option>ROG Flow Z13</option><option>Alienware x14</option></select></div>
                            <div class="col-md-6"><label class="form-label" for="supportOrder">Order ID</label><input id="supportOrder" type="text" class="form-control" placeholder="Optional, e.g. ORD-12345678"></div>
                            <div class="col-md-6"><label class="form-label d-block">Priority</label><div class="d-flex gap-2"><label class="priority-option flex-fill"><input type="radio" name="priority" value="Normal" checked> Normal</label><label class="priority-option flex-fill"><input type="radio" name="priority" value="Urgent"> Urgent</label></div></div>
                            <div class="col-12"><label class="form-label" for="supportMessage">Message</label><textarea id="supportMessage" class="form-control" placeholder="Describe the issue, error, or question..." required></textarea><div class="text-end text-secondary small mt-1"><span id="messageCount">0</span>/500</div></div>
                            <div class="col-12 d-flex justify-content-between align-items-center gap-3 flex-wrap"><small class="text-secondary"><i class="fa-solid fa-lock me-1"></i> Your details are kept private.</small><button type="submit" class="support-submit px-4">Send support request <i class="fa-solid fa-arrow-right ms-2"></i></button></div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-4"><div class="support-side-note mb-3"><h5 class="text-white fw-bold">Before you send</h5><p class="text-secondary small mb-2">Include your order ID and laptop model for a faster answer.</p><a href="{{ route('orders.track') }}" class="text-info text-decoration-none small fw-bold">Track an existing order <i class="fa-solid fa-arrow-right ms-1"></i></a></div><div class="support-side-note"><h5 class="text-white fw-bold">Quick answers</h5><p class="text-secondary small mb-2">Payment, delivery, warranty, returns, and product setup guidance.</p><a href="mailto:support@arsenal.com" class="text-info text-decoration-none small">support@arsenal.com</a></div></div>
        </div>
    </div>
    </div>

    <script>
        const supportMessage = document.getElementById('supportMessage');
        const messageCount = document.getElementById('messageCount');
        supportMessage.addEventListener('input', () => {
            if (supportMessage.value.length > 500) supportMessage.value = supportMessage.value.slice(0, 500);
            messageCount.textContent = supportMessage.value.length;
        });
        document.getElementById('supportForm').addEventListener('submit', (event) => {
            event.preventDefault();
            const ticket = { id: 'ARS-' + Date.now().toString().slice(-6), topic: document.getElementById('supportTopic').value, createdAt: new Date().toISOString() };
            localStorage.setItem('arsenalSupportTicket', JSON.stringify(ticket));
            document.getElementById('supportSuccess').classList.remove('d-none');
            event.target.reset();
            messageCount.textContent = '0';
        });
    </script>

@endsection
