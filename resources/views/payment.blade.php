<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Arsenal | Payment</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #0a0e27 0%, #1a1f3a 100%);
            font-family: 'Inter', sans-serif;
            color: #e2e8f0;
            min-height: 100vh;
            padding: 60px 0;
        }
        .navbar-premium {
            background: linear-gradient(90deg, #0a0e27 0%, #1a1f3a 100%);
            border-bottom: 2px solid rgba(220, 38, 38, 0.3);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .navbar-brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            font-size: 22px;
            font-weight: 900;
            letter-spacing: .12rem;
            text-decoration: none;
            text-transform: uppercase;
        }
        .payment-brand-mark,
        .payment-brand-mark .arsenal-logo-wrapper,
        .payment-brand-mark .arsenal-logo-box,
        .payment-brand-mark svg {
            width: 46px;
            height: 46px;
            display: block;
        }
        .section-header {
            margin-bottom: 40px;
        }
        .section-title {
            font-size: 36px;
            font-weight: 900;
            color: #fff;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .payment-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        /* PAYMENT METHODS */
        .payment-methods-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .payment-method {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(20, 24, 47, 0.8) 100%);
            border: 2px solid rgba(220, 38, 38, 0.3);
            border-radius: 15px;
            padding: 30px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            text-align: center;
        }
        .payment-method:hover {
            transform: translateY(-10px);
            border-color: #ff5a3f;
            box-shadow: 0 20px 40px rgba(255, 90, 63, 0.2);
        }
        .payment-method.active {
            background: linear-gradient(135deg, rgba(255, 90, 63, 0.2) 0%, rgba(255, 45, 45, 0.1) 100%);
            border-color: #ff5a3f;
            box-shadow: 0 0 30px rgba(255, 90, 63, 0.3);
        }
        .payment-icon {
            font-size: 48px;
            margin-bottom: 15px;
            display: block;
            color: #ff6a4a;
        }
        .payment-name {
            font-size: 18px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .payment-desc {
            font-size: 13px;
            color: #94a3b8;
            margin-bottom: 15px;
        }
        .payment-benefit {
            font-size: 12px;
            color: #ff5a3f;
            font-weight: 600;
        }
        .checkbox-custom {
            position: absolute;
            top: 15px;
            right: 15px;
            width: 24px;
            height: 24px;
            border: 2px solid #ff5a3f;
            border-radius: 50%;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .checkbox-custom.checked {
            background: linear-gradient(135deg, #ff5a3f 0%, #ff2d2d 100%);
        }
        .checkbox-custom.checked::after {
            content: "\f00c";
            font-family: "Font Awesome 6 Free";
            color: #fff;
            font-weight: bold;
        }
        
        /* ORDER SUMMARY */
        .order-summary {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(20, 24, 47, 0.8) 100%);
            border: 1px solid rgba(220, 38, 38, 0.3);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
        }
        .summary-title {
            font-size: 20px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 20px;
            text-transform: uppercase;
        }
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(220, 38, 38, 0.2);
        }
        .summary-item:last-child {
            border-bottom: none;
        }
        .summary-label {
            color: #cbd5e1;
            font-weight: 500;
        }
        .summary-value {
            color: #e2e8f0;
            font-weight: 600;
        }
        .summary-total {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid rgba(255, 90, 63, 0.3);
            font-size: 24px;
            font-weight: 900;
        }
        .total-value {
            background: linear-gradient(135deg, #ff5a3f 0%, #ff2d2d 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* BUTTONS */
        .btn-place-order {
            background: linear-gradient(135deg, #ff5a3f 0%, #ff2d2d 100%);
            border: none;
            color: white;
            padding: 15px 40px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-radius: 50px;
            width: 100%;
            font-size: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 0 30px rgba(255, 90, 63, 0.3);
        }
        .btn-place-order:hover {
            box-shadow: 0 0 50px rgba(255, 90, 63, 0.6);
            transform: translateY(-3px);
            color: white;
        }
        .btn-place-order:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <div class="payment-container px-4">
        <div class="section-header">
            <h1 class="section-title">Select Payment Method</h1>
            <p style="color: #cbd5e1; font-size: 16px;">Choose how you want to pay for your order</p>
        </div>

        <!-- PAYMENT METHODS -->
        <div class="payment-methods-grid">
            <!-- RAZORPAY -->
            <div class="payment-method active" onclick="selectPayment(this, 'razorpay')">
                <div class="checkbox-custom checked"></div>
                <span class="payment-icon"><i class="fa-solid fa-wallet" aria-hidden="true"></i></span>
                <div class="payment-name">RAZORPAY</div>
                <div class="payment-desc">Credit/Debit Card, UPI, Wallet</div>
                <div class="payment-benefit">Save 10% instantly</div>
            </div>

            <!-- CREDIT CARD -->
            <div class="payment-method" onclick="selectPayment(this, 'credit-card')">
                <div class="checkbox-custom"></div>
                <span class="payment-icon"><i class="fa-solid fa-credit-card" aria-hidden="true"></i></span>
                <div class="payment-name">CREDIT CARD</div>
                <div class="payment-desc">Visa, Mastercard, Amex</div>
                <div class="payment-benefit">0% interest EMI</div>
            </div>

            <!-- UPI -->
            <div class="payment-method" onclick="selectPayment(this, 'upi')">
                <div class="checkbox-custom"></div>
                <span class="payment-icon"><i class="fa-solid fa-mobile-screen-button" aria-hidden="true"></i></span>
                <div class="payment-name">UPI</div>
                <div class="payment-desc">Google Pay, PhonePe, BHIM</div>
                <div class="payment-benefit">Instant cashback</div>
            </div>

            <!-- CASH ON DELIVERY -->
            <div class="payment-method" onclick="selectPayment(this, 'cod')">
                <div class="checkbox-custom"></div>
                <span class="payment-icon"><i class="fa-solid fa-box-open" aria-hidden="true"></i></span>
                <div class="payment-name">CASH ON DELIVERY</div>
                <div class="payment-desc">Pay when you receive order</div>
                <div class="payment-benefit">5% convenience fee</div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8" id="paymentDetailsColumn">
                <!-- RAZORPAY DETAILS -->
                <div id="razorpay-details" class="order-summary">
                    <div class="summary-title"><i class="fas fa-credit-card"></i> Razorpay Payment</div>
                    <p style="color: #94a3b8; margin-bottom: 20px;">Quick and secure payment with 10% instant discount</p>
                    <div class="summary-item">
                        <span class="summary-label">Payment Methods Accepted</span>
                        <span class="summary-value">All Cards, UPI, Wallets</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Processing Time</span>
                        <span class="summary-value">Instant</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Discount</span>
                        <span style="color: #10b981; font-weight: 600;">-10% OFF</span>
                    </div>
                </div>

                <!-- CREDIT CARD DETAILS -->
                <div id="credit-card-details" class="order-summary d-none">
                    <div class="summary-title"><i class="fas fa-university"></i> Credit Card Payment</div>
                    <p style="color: #94a3b8; margin-bottom: 20px;">Secure card payment with EMI options</p>
                    <div class="summary-item">
                        <span class="summary-label">Cards Accepted</span>
                        <span class="summary-value">Visa, Mastercard, Amex</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Processing Time</span>
                        <span class="summary-value">1-2 minutes</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">EMI Available</span>
                        <span style="color: #10b981; font-weight: 600;">0% Interest</span>
                    </div>
                </div>

                <!-- UPI DETAILS -->
                <div id="upi-details" class="order-summary d-none">
                    <div class="summary-title"><i class="fas fa-mobile-alt"></i> UPI Payment</div>
                    <p style="color: #94a3b8; margin-bottom: 20px;">Fast mobile payment with instant cashback</p>
                    <div class="summary-item">
                        <span class="summary-label">Supported Apps</span>
                        <span class="summary-value">Google Pay, PhonePe, BHIM</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Processing Time</span>
                        <span class="summary-value">Instant</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Cashback</span>
                        <span style="color: #10b981; font-weight: 600;">Up to 5%</span>
                    </div>
                </div>

                <!-- COD DETAILS -->
                <div id="cod-details" class="order-summary d-none">
                    <div class="summary-title"><i class="fas fa-box"></i> Cash on Delivery</div>
                    <p style="color: #94a3b8; margin-bottom: 20px;">Pay when you receive your order</p>
                    <div class="summary-item">
                        <span class="summary-label">Payment Method</span>
                        <span class="summary-value">Cash/Card at doorstep</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Delivery Time</span>
                        <span class="summary-value">3-5 business days</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Convenience Fee</span>
                        <span style="color: #ff5a3f; font-weight: 600;">+5%</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- ORDER SUMMARY SIDEBAR -->
                <div class="order-summary">
                    <div class="summary-title">ORDER SUMMARY</div>
                    
                    <div class="summary-item">
                        <span class="summary-label">Subtotal</span>
                        <span class="summary-value" id="subtotal-price">$0.00</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Shipping</span>
                        <span class="summary-value">FREE</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label" id="discount-label">Discount</span>
                        <span class="summary-value" id="discount-value" style="color: #10b981;">-$275.80</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Tax</span>
                        <span class="summary-value">$0.00</span>
                    </div>

                    <div class="summary-total">
                        <span>TOTAL</span>
                        <span class="total-value" id="total-price">$2,482.20</span>
                    </div>

                    <button class="btn-place-order mt-4" id="placeOrderButton" type="button">
                        <i class="fas fa-lock"></i> PLACE ORDER
                    </button>
                    <p style="text-align: center; color: #94a3b8; font-size: 12px; margin-top: 15px;">
                        <i class="fas fa-shield-alt"></i> Your payment is secured with SSL encryption
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        async function getCheckoutCart() {
            try {
                const response = await fetch('/cart/data', { headers: { 'Accept': 'application/json' } });
                if (!response.ok) return [];
                const data = await response.json();
                return Array.isArray(data.items)
                    ? data.items.filter(item => item && item.slug && Number(item.price) > 0 && Number(item.quantity || 1) > 0)
                    : [];
            } catch (error) {
                return [];
            }
        }

        function updateOrderSummary(method, subtotal) {
            let discountLabel = 'Discount';
            let discountValue = '$0.00';
            let discountColor = '#cbd5e1';
            let total = subtotal;

            if (method === 'razorpay') {
                discountLabel = 'Discount (10%)';
                discountValue = '-$' + (subtotal * 0.10).toFixed(2);
                discountColor = '#10b981';
                total = subtotal * 0.90;
            } else if (method === 'credit-card') {
                discountLabel = 'Interest';
                discountValue = '0% EMI';
                discountColor = '#10b981';
            } else if (method === 'upi') {
                discountLabel = 'Cashback';
                discountValue = 'Up to 5%';
                discountColor = '#10b981';
            } else if (method === 'cod') {
                discountLabel = 'Convenience Fee';
                discountValue = '+$' + (subtotal * 0.05).toFixed(2);
                discountColor = '#ff5a3f';
                total = subtotal * 1.05;
            }

            document.getElementById('discount-label').textContent = discountLabel;
            document.getElementById('discount-value').textContent = discountValue;
            document.getElementById('discount-value').style.color = discountColor;
            document.getElementById('subtotal-price').textContent = '$' + subtotal.toFixed(2);
            document.getElementById('total-price').textContent = '$' + total.toFixed(2);
        }

        function renderBillingAddressForm() {
            const column = document.getElementById('paymentDetailsColumn');
            if (!column) {
                return;
            }

            const formId = ['cod', 'Address', 'Form'].join('');
            const existing = document.getElementById(formId);
            if (existing) {
                existing.remove();
            }

            const selectedPayment = document.querySelector('.payment-method.active');
            const method = selectedPayment ? selectedPayment.getAttribute('data-method') : 'razorpay';

            if (method !== 'cod') {
                return;
            }

            const fieldIds = {
                fullName: ['billing', 'Full', 'Name'].join(''),
                phone: ['billing', 'Phone'].join(''),
                address: ['billing', 'Address'].join(''),
                city: ['billing', 'City'].join(''),
                pin: ['billing', 'Pin'].join('')
            };

            const titleText = ['Delivery', ' Address'].join('');
            const helperText = ['Enter', ' the', ' address', ' where', ' your', ' order', ' should', ' be', ' delivered.'].join('');

            const formMarkup = `
                <div id="${formId}" class="order-summary">
                    <div class="summary-title"><i class="fas fa-location-dot"></i> ${titleText}</div>
                    <p style="color: #94a3b8; margin-bottom: 20px;">${helperText}</p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="summary-label d-block mb-2">Full Name</label>
                            <input type="text" id="${fieldIds.fullName}" class="form-control" style="background: rgba(15,23,42,.9); border: 1px solid rgba(148,163,184,.2); color: #e2e8f0; border-radius: 10px;" placeholder="Your name">
                        </div>
                        <div class="col-md-6">
                            <label class="summary-label d-block mb-2">Phone</label>
                            <input type="tel" id="${fieldIds.phone}" class="form-control" style="background: rgba(15,23,42,.9); border: 1px solid rgba(148,163,184,.2); color: #e2e8f0; border-radius: 10px;" placeholder="+91 98765 43210">
                        </div>
                        <div class="col-12">
                            <label class="summary-label d-block mb-2">Address</label>
                            <textarea id="${fieldIds.address}" class="form-control" rows="3" style="background: rgba(15,23,42,.9); border: 1px solid rgba(148,163,184,.2); color: #e2e8f0; border-radius: 10px;" placeholder="House / flat / street / area"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="summary-label d-block mb-2">City</label>
                            <input type="text" id="${fieldIds.city}" class="form-control" style="background: rgba(15,23,42,.9); border: 1px solid rgba(148,163,184,.2); color: #e2e8f0; border-radius: 10px;" placeholder="Mumbai">
                        </div>
                        <div class="col-md-6">
                            <label class="summary-label d-block mb-2">PIN Code</label>
                            <input type="text" id="${fieldIds.pin}" class="form-control" style="background: rgba(15,23,42,.9); border: 1px solid rgba(148,163,184,.2); color: #e2e8f0; border-radius: 10px;" placeholder="400001">
                        </div>
                    </div>
                </div>`;

            column.insertAdjacentHTML('afterend', formMarkup);
            loadBillingAddress();
        }

        async function selectPayment(element, method) {
            document.querySelectorAll('.payment-method').forEach(el => {
                el.classList.remove('active');
                el.querySelector('.checkbox-custom').classList.remove('checked');
            });

            element.classList.add('active');
            element.setAttribute('data-method', method);
            element.querySelector('.checkbox-custom').classList.add('checked');

            document.querySelectorAll('[id$="-details"]').forEach(el => {
                el.classList.add('d-none');
            });

            const selectedDetails = document.getElementById(method + '-details');
            if (selectedDetails) {
                selectedDetails.classList.remove('d-none');
            }

            const formId = ['cod', 'Address', 'Form'].join('');
            if (method !== 'cod') {
                const oldForm = document.getElementById(formId);
                if (oldForm) oldForm.remove();
            }

            if (method === 'cod') {
                renderBillingAddressForm();
            }

            const cart = await getCheckoutCart();
            const subtotal = cart.reduce((sum, item) => sum + (Number(item.price) * Number(item.quantity || 1)), 0);
            updateOrderSummary(method, subtotal);
        }

        function saveBillingAddress() {
            const fieldIds = {
                fullName: ['billing', 'Full', 'Name'].join(''),
                phone: ['billing', 'Phone'].join(''),
                address: ['billing', 'Address'].join(''),
                city: ['billing', 'City'].join(''),
                pin: ['billing', 'Pin'].join('')
            };

            const billingData = {
                full_name: document.getElementById(fieldIds.fullName)?.value || '',
                phone: document.getElementById(fieldIds.phone)?.value || '',
                address: document.getElementById(fieldIds.address)?.value || '',
                city: document.getElementById(fieldIds.city)?.value || '',
                pin: document.getElementById(fieldIds.pin)?.value || ''
            };

            localStorage.setItem('deliveryAddress', JSON.stringify(billingData));
        }

        function loadBillingAddress() {
            const fieldIds = {
                fullName: ['billing', 'Full', 'Name'].join(''),
                phone: ['billing', 'Phone'].join(''),
                address: ['billing', 'Address'].join(''),
                city: ['billing', 'City'].join(''),
                pin: ['billing', 'Pin'].join('')
            };

            const saved = JSON.parse(localStorage.getItem('deliveryAddress') || '{}');
            if (!saved || !Object.keys(saved).length) {
                return;
            }

            const fullName = document.getElementById(fieldIds.fullName);
            const phone = document.getElementById(fieldIds.phone);
            const address = document.getElementById(fieldIds.address);
            const city = document.getElementById(fieldIds.city);
            const pin = document.getElementById(fieldIds.pin);

            if (fullName) fullName.value = saved.full_name || '';
            if (phone) phone.value = saved.phone || '';
            if (address) address.value = saved.address || '';
            if (city) city.value = saved.city || '';
            if (pin) pin.value = saved.pin || '';
        }

        document.getElementById('placeOrderButton')?.addEventListener('click', async function () {
            const cart = await getCheckoutCart();
            if (!cart.length) {
                alert('Your cart is empty. Add a laptop before continuing to payment.');
                window.location.href = '/cart';
                return;
            }

            const selectedPayment = document.querySelector('.payment-method.active');
            const method = selectedPayment ? selectedPayment.getAttribute('data-method') : 'razorpay';

            if (method === 'cod') {
                const fieldIds = {
                    fullName: ['billing', 'Full', 'Name'].join(''),
                    phone: ['billing', 'Phone'].join(''),
                    address: ['billing', 'Address'].join(''),
                    city: ['billing', 'City'].join(''),
                    pin: ['billing', 'Pin'].join('')
                };

                const required = [
                    document.getElementById(fieldIds.fullName),
                    document.getElementById(fieldIds.phone),
                    document.getElementById(fieldIds.address),
                    document.getElementById(fieldIds.city),
                    document.getElementById(fieldIds.pin)
                ];

                const isValid = required.every(field => field && field.value.trim() !== '');
                if (!isValid) {
                    alert('Please enter your delivery address before placing the order.');
                    return;
                }
            }

            saveBillingAddress();
            const subtotal = cart.reduce((sum, item) => sum + (Number(item.price) * Number(item.quantity || 1)), 0);
            const discount = method === 'razorpay' ? subtotal * 0.10 : 0;
            const fee = method === 'cod' ? subtotal * 0.05 : 0;
            localStorage.setItem('arsenalOrder', JSON.stringify({
                id: 'ORD-' + Date.now().toString().slice(-8),
                paymentMethod: method,
                total: subtotal - discount + fee,
                createdAt: new Date().toISOString(),
                status: 'confirmed',
                trackingStep: 0,
                location: { label: 'Arsenal Fulfillment Center', city: 'London, UK', latitude: 51.5074, longitude: -0.1278 },
                items: cart,
            }));
            await fetch('/cart', {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
            });
            window.location.href = '/checkout/confirm';
        });

        document.addEventListener('DOMContentLoaded', async function () {
            const cart = await getCheckoutCart();
            if (!cart.length) {
                alert('Your cart is empty. Add a laptop before continuing to payment.');
                window.location.replace('/cart');
                return;
            }
            const initialMethod = document.querySelector('.payment-method.active');
            if (initialMethod) {
                initialMethod.setAttribute('data-method', 'razorpay');
                const subtotal = cart.reduce((sum, item) => sum + (Number(item.price) * Number(item.quantity || 1)), 0);
                updateOrderSummary('razorpay', subtotal);
            }
        });
    </script>
</body>
</html>
