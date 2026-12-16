<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsenal | Order Confirmed</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        @keyframes scaleUp {
            from { opacity: 0; transform: scale(0.8) rotateZ(-5deg); }
            to { opacity: 1; transform: scale(1) rotateZ(0deg); }
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }
        body {
            background: linear-gradient(135deg, #010306 0%, #1a0f2e 100%);
            background-attachment: fixed;
            font-family: 'Inter', sans-serif;
            color: #e2e8f0;
            min-height: 100vh;
        }
        .success-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            animation: fadeIn 0.8s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .success-card {
            background: rgba(30, 41, 59, 0.95);
            border: 2px solid rgba(16, 185, 129, 0.6);
            border-radius: 20px;
            text-align: center;
            padding: 80px 40px;
            max-width: 600px;
            box-shadow: 0 20px 60px rgba(16, 185, 129, 0.2), 0 0 60px rgba(16, 185, 129, 0.1);
            animation: scaleUp 0.8s ease;
        }
        .success-card h1 {
            animation: bounce 1.5s ease infinite;
        }
        .brand-mark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 110px;
            height: 110px;
            margin-bottom: 1.5rem;
            border-radius: 18px;
            background: rgba(8, 12, 20, 0.8);
            border: 1px solid rgba(30, 167, 255, 0.5);
            box-shadow: 0 0 30px rgba(30, 167, 255, 0.12);
        }
        .brand-mark svg {
            width: 72px;
            height: 72px;
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-card">
            <div class="brand-mark">
                <svg viewBox="0 0 160 160" aria-label="Arsenal logo" role="img">
                    <rect x="9" y="9" width="142" height="142" rx="12" fill="#050b17" stroke="#1ea7ff" stroke-width="4"/>
                    <path d="M114 38H63C41 38 26 51 26 71V79C26 99 41 112 63 112H114" fill="none" stroke="#ff3b2f" stroke-width="12" stroke-linecap="round"/>
                    <path d="M72 40V88H116" fill="none" stroke="#ffffff" stroke-width="10" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M72 88H116" fill="none" stroke="#ffffff" stroke-width="10" stroke-linecap="round"/>
                    <path d="M63 44L49 58" fill="none" stroke="#ffffff" stroke-width="6" stroke-linecap="round" opacity="0.9"/>
                    <path d="M82 102L96 118" fill="none" stroke="#ff3b2f" stroke-width="7" stroke-linecap="round"/>
                    <path d="M92 26L111 26" fill="none" stroke="#1ea7ff" stroke-width="5" stroke-linecap="round" opacity="0.8"/>
                    <path d="M97 122L118 122" fill="none" stroke="#1ea7ff" stroke-width="5" stroke-linecap="round" opacity="0.8"/>
                </svg>
            </div>
            <h1 class="text-white fw-bold mb-2">Order Placed Successfully!</h1>
            <p class="text-secondary mb-4">Thank you for shopping with Arsenal. Your order is confirmed and being prepared.</p>
            
            <div class="alert alert-info">
                <p class="mb-0"><strong>Estimated Delivery:</strong> Within 1 week</p>
                <p class="mb-0 text-secondary small">Your package will be delivered to your provided address.</p>
            </div>

            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 mt-4">
                <a href="/home" class="btn btn-danger fw-bold">Continue Shopping</a>
                <a href="/orders/track" class="btn btn-outline-info fw-bold">Track Your Order</a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
