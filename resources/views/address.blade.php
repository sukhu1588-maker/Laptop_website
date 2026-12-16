<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsenal | Delivery Address</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #010306 0%, #1a0f2e 100%);
            font-family: 'Inter', sans-serif;
            color: #e2e8f0;
        }
        .navbar-custom {
            background: rgba(15, 23, 42, 0.95) !important;
            border-bottom: 1px solid rgba(220, 38, 38, 0.3);
        }
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .form-card {
            background: rgba(30, 41, 59, 0.95);
            border: 2px solid rgba(16, 185, 129, 0.3);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3), 0 0 50px rgba(16, 185, 129, 0.05);
            animation: slideInRight 0.8s ease;
            transition: all 0.4s ease;
        }
        .form-card:hover {
            border-color: rgba(16, 185, 129, 0.5);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3), 0 0 50px rgba(16, 185, 129, 0.15);
        }
        .form-control {
            background: rgba(15, 23, 42, 0.9);
            border: 2px solid rgba(148, 163, 184, 0.2);
            color: #e2e8f0;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            background: rgba(15, 23, 42, 0.95);
            border-color: rgba(16, 185, 129, 0.6);
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.2);
            color: #e2e8f0;
        }
        .form-label {
            color: #cbd5e1;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .btn-save {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            transition: all 0.4s ease;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .btn-save:hover {
            box-shadow: 0 0 40px rgba(16, 185, 129, 0.5), 0 0 80px rgba(16, 185, 129, 0.2);
            transform: translateY(-3px);
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <h2 class="text-white fw-bold mb-2">Delivery Address</h2>
                <p class="text-secondary mb-4">Enter where you want your order delivered</p>

                <div class="form-card p-5">
                    <form id="addressForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" id="full_name" class="form-control" placeholder="Your name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" id="phone" class="form-control" placeholder="+91 98765 43210" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea id="address" class="form-control" rows="3" placeholder="House / Apartment / Street / Area" required></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">City</label>
                                <input type="text" id="city" class="form-control" placeholder="Mumbai" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">PIN Code</label>
                                <input type="text" id="pin" class="form-control" placeholder="400001" required>
                            </div>
                        </div>

                        <div id="addressError" class="alert alert-danger d-none" role="alert"></div>

                        <button type="submit" class="btn btn-save btn-success w-100 fw-bold py-2">Save Address & Continue</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function validateAddressForm() {
            const requiredFields = ['full_name', 'phone', 'address', 'city', 'pin'];
            let hasError = false;

            requiredFields.forEach((fieldId) => {
                const field = document.getElementById(fieldId);
                if (!field || !field.value.trim()) {
                    hasError = true;
                    field?.classList.add('is-invalid');
                } else {
                    field?.classList.remove('is-invalid');
                }
            });

            const errorBox = document.getElementById('addressError');
            if (hasError) {
                errorBox.textContent = 'Please fill in all delivery details before continuing.';
                errorBox.classList.remove('d-none');
                return false;
            }

            errorBox.classList.add('d-none');
            return true;
        }

        // Handle form submission
        document.getElementById('addressForm').addEventListener('submit', function(e) {
            e.preventDefault();

            if (validateAddressForm()) {
                // Save address to localStorage
                const addressData = {
                    full_name: document.getElementById('full_name').value,
                    phone: document.getElementById('phone').value,
                    address: document.getElementById('address').value,
                    city: document.getElementById('city').value,
                    pin: document.getElementById('pin').value,
                    savedAt: new Date().toLocaleString()
                };

                localStorage.setItem('deliveryAddress', JSON.stringify(addressData));

                // Redirect to payment page
                window.location.href = '/checkout/payment';
            }
        });

        // Load existing address if available
        document.addEventListener('DOMContentLoaded', function() {
            const savedAddress = JSON.parse(localStorage.getItem('deliveryAddress'));
            if (savedAddress) {
                document.getElementById('full_name').value = savedAddress.full_name;
                document.getElementById('phone').value = savedAddress.phone;
                document.getElementById('address').value = savedAddress.address;
                document.getElementById('city').value = savedAddress.city;
                document.getElementById('pin').value = savedAddress.pin;
            }
        });
    </script>
</body>
</html>
