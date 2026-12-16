@extends('layouts.master')

@section('title', 'Arsenal | Categories')

@section('content')
<style>
        body {
            background: linear-gradient(135deg, #0a0e27 0%, #1a1f3a 100%);
            font-family: 'Inter', sans-serif;
            color: #e2e8f0;
            min-height: 100vh;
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
            font-size: 28px;
            font-weight: 900;
            background: linear-gradient(135deg, #ff5a3f 0%, #ff2d2d 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .section-title {
            font-size: 36px;
            font-weight: 900;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: -1px;
            margin-bottom: 30px;
        }
        .component-section {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(20, 24, 47, 0.8) 100%);
            border: 1px solid rgba(220, 38, 38, 0.3);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 25px;
            transition: all 0.3s ease;
        }
        .component-section:hover {
            border-color: rgba(255, 90, 63, 0.5);
        }
        .component-title {
            font-size: 18px;
            font-weight: 700;
            color: #fff;
            text-transform: uppercase;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .component-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            color: #ff5a3f;
            font-size: 18px;
            font-weight: 800;
        }
        .component-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(100%, 175px), 1fr));
            gap: 15px;
        }
        .component-item {
            width: 100%;
            min-width: 0;
            background: rgba(15, 23, 42, 0.6);
            border: 2px solid rgba(220, 38, 38, 0.3);
            border-radius: 10px;
            padding: 18px 14px;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
            position: relative;
        }
        .component-item:hover {
            border-color: #ff5a3f;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(255, 90, 63, 0.2);
        }
        .component-item.selected {
            background: linear-gradient(135deg, rgba(255, 90, 63, 0.2) 0%, rgba(255, 45, 45, 0.1) 100%);
            border-color: #ff5a3f;
            box-shadow: 0 0 20px rgba(255, 90, 63, 0.3);
        }
        .component-item-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            margin-bottom: 10px;
            font-size: 26px;
            color: #ff5a3f;
        }
        .component-item-name {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 0.88rem;
            font-weight: 600;
            line-height: 1.4;
            color: #f1f5f9;
            margin: 0 0 7px;
            overflow-wrap: anywhere;
        }
        .component-item-price {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 0.95rem;
            font-weight: 700;
            background: linear-gradient(135deg, #ff5a3f 0%, #ff2d2d 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .checkmark {
            position: absolute;
            top: 5px;
            right: 5px;
            width: 24px;
            height: 24px;
            background: linear-gradient(135deg, #ff5a3f 0%, #ff2d2d 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .component-item.selected .checkmark {
            opacity: 1;
        }
        
        /* BUILD SUMMARY */
        .build-summary {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(20, 24, 47, 0.8) 100%);
            border: 2px solid rgba(255, 90, 63, 0.5);
            border-radius: 15px;
            padding: 30px;
            position: sticky;
            top: 100px;
            height: fit-content;
        }
        @media (max-width: 991px) {
            .build-summary { position: static; }
            .component-section { padding: 22px 18px; }
        }
        @media (max-width: 575px) {
            .component-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
            .component-item { padding: 16px 10px; }
            .component-item-name { font-size: 0.82rem; }
            .section-title { font-size: 1.8rem; }
        }
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(220, 38, 38, 0.2);
            font-size: 13px;
        }
        .summary-item:last-child {
            border-bottom: none;
        }
        .summary-label {
            color: #cbd5e1;
        }
        .summary-value {
            color: #e2e8f0;
            font-weight: 600;
        }
        .build-total {
            background: linear-gradient(135deg, rgba(255, 90, 63, 0.2) 0%, rgba(255, 45, 45, 0.1) 100%);
            border-top: 2px solid rgba(255, 90, 63, 0.3);
            padding-top: 15px;
            margin-top: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 20px;
            font-weight: 900;
        }
        .build-total .price {
            background: linear-gradient(135deg, #ff5a3f 0%, #ff2d2d 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .btn-add-build {
            background: linear-gradient(135deg, #ff5a3f 0%, #ff2d2d 100%);
            border: none;
            color: white;
            padding: 15px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-radius: 50px;
            width: 100%;
            margin-top: 20px;
            transition: all 0.3s ease;
            box-shadow: 0 0 30px rgba(255, 90, 63, 0.3);
        }
        .btn-add-build:hover {
            box-shadow: 0 0 50px rgba(255, 90, 63, 0.6);
            transform: translateY(-3px);
            color: white;
        }
    </style>
    <div class="container-fluid px-4" style="padding: 50px 0;">
        <h1 class="section-title">Build Your Custom Gaming PC</h1>
        
        <div class="row">
            <div class="col-lg-8">
                
                <!-- CPU -->
                <div class="component-section">
                    <div class="component-title">
                        <span class="component-icon">⚙</span> Processor (CPU)
                    </div>
                    <div class="component-grid">
                        <div class="component-item selected" onclick="selectComponent(this, 'CPU', 'Intel i9-14900K', 589)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">⚙</div>
                            <div class="component-item-name">Intel i9-14900K</div>
                            <div class="component-item-price">$589</div>
                        </div>
                        <div class="component-item" onclick="selectComponent(this, 'CPU', 'AMD Ryzen 9 7950X', 549)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">⚙</div>
                            <div class="component-item-name">Ryzen 9 7950X</div>
                            <div class="component-item-price">$549</div>
                        </div>
                        <div class="component-item" onclick="selectComponent(this, 'CPU', 'Intel i7-14700K', 399)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">⚙</div>
                            <div class="component-item-name">Intel i7-14700K</div>
                            <div class="component-item-price">$399</div>
                        </div>
                        <div class="component-item" onclick="selectComponent(this, 'CPU', 'AMD Ryzen 7 7700X', 329)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">⚙</div>
                            <div class="component-item-name">Ryzen 7 7700X</div>
                            <div class="component-item-price">$329</div>
                        </div>
                    </div>
                </div>

                <!-- GPU -->
                <div class="component-section">
                    <div class="component-title">
                        <span class="component-icon">GPU</span> Graphics Card (GPU)
                    </div>
                    <div class="component-grid">
                        <div class="component-item" onclick="selectComponent(this, 'GPU', 'RTX 4090', 1899)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">GPU</div>
                            <div class="component-item-name">RTX 4090</div>
                            <div class="component-item-price">$1,899</div>
                        </div>
                        <div class="component-item selected" onclick="selectComponent(this, 'GPU', 'RTX 4080', 1199)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">GPU</div>
                            <div class="component-item-name">RTX 4080</div>
                            <div class="component-item-price">$1,199</div>
                        </div>
                        <div class="component-item" onclick="selectComponent(this, 'GPU', 'RTX 4070', 799)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">GPU</div>
                            <div class="component-item-name">RTX 4070</div>
                            <div class="component-item-price">$799</div>
                        </div>
                        <div class="component-item" onclick="selectComponent(this, 'GPU', 'RTX 4060 Ti', 499)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">GPU</div>
                            <div class="component-item-name">RTX 4060 Ti</div>
                            <div class="component-item-price">$499</div>
                        </div>
                    </div>
                </div>

                <!-- MOTHERBOARD -->
                <div class="component-section">
                    <div class="component-title">
                        <span class="component-icon">MB</span> Motherboard
                    </div>
                    <div class="component-grid">
                        <div class="component-item" onclick="selectComponent(this, 'Motherboard', 'X670E Extreme', 699)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">MB</div>
                            <div class="component-item-name">X670E Extreme</div>
                            <div class="component-item-price">$699</div>
                        </div>
                        <div class="component-item selected" onclick="selectComponent(this, 'Motherboard', 'B650 WiFi', 249)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">MB</div>
                            <div class="component-item-name">B650 WiFi</div>
                            <div class="component-item-price">$249</div>
                        </div>
                        <div class="component-item" onclick="selectComponent(this, 'Motherboard', 'Z790 Gaming', 389)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">MB</div>
                            <div class="component-item-name">Z790 Gaming</div>
                            <div class="component-item-price">$389</div>
                        </div>
                        <div class="component-item" onclick="selectComponent(this, 'Motherboard', 'X570 Creator', 329)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">MB</div>
                            <div class="component-item-name">X570 Creator</div>
                            <div class="component-item-price">$329</div>
                        </div>
                    </div>
                </div>

                <!-- RAM -->
                <div class="component-section">
                    <div class="component-title">
                        <span class="component-icon">RAM</span> Memory (RAM)
                    </div>
                    <div class="component-grid">
                        <div class="component-item" onclick="selectComponent(this, 'RAM', '64GB DDR5', 349)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">RAM</div>
                            <div class="component-item-name">64GB DDR5</div>
                            <div class="component-item-price">$349</div>
                        </div>
                        <div class="component-item selected" onclick="selectComponent(this, 'RAM', '32GB DDR5', 179)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">RAM</div>
                            <div class="component-item-name">32GB DDR5</div>
                            <div class="component-item-price">$179</div>
                        </div>
                        <div class="component-item" onclick="selectComponent(this, 'RAM', '16GB DDR5', 99)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">RAM</div>
                            <div class="component-item-name">16GB DDR5</div>
                            <div class="component-item-price">$99</div>
                        </div>
                    </div>
                </div>

                <!-- STORAGE -->
                <div class="component-section">
                    <div class="component-title">
                        <span class="component-icon">SSD</span> Storage (SSD)
                    </div>
                    <div class="component-grid">
                        <div class="component-item" onclick="selectComponent(this, 'Storage', '4TB NVMe', 399)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">SSD</div>
                            <div class="component-item-name">4TB NVMe</div>
                            <div class="component-item-price">$399</div>
                        </div>
                        <div class="component-item selected" onclick="selectComponent(this, 'Storage', '2TB NVMe', 179)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">SSD</div>
                            <div class="component-item-name">2TB NVMe</div>
                            <div class="component-item-price">$179</div>
                        </div>
                        <div class="component-item" onclick="selectComponent(this, 'Storage', '1TB NVMe', 89)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">SSD</div>
                            <div class="component-item-name">1TB NVMe</div>
                            <div class="component-item-price">$89</div>
                        </div>
                    </div>
                </div>

                <!-- POWER SUPPLY -->
                <div class="component-section">
                    <div class="component-title">
                        <span class="component-icon">PSU</span> Power Supply (PSU)
                    </div>
                    <div class="component-grid">
                        <div class="component-item" onclick="selectComponent(this, 'PSU', '1200W Gold', 229)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">PSU</div>
                            <div class="component-item-name">1200W Gold</div>
                            <div class="component-item-price">$229</div>
                        </div>
                        <div class="component-item selected" onclick="selectComponent(this, 'PSU', '850W Gold', 159)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">PSU</div>
                            <div class="component-item-name">850W Gold</div>
                            <div class="component-item-price">$159</div>
                        </div>
                        <div class="component-item" onclick="selectComponent(this, 'PSU', '750W Bronze', 109)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">PSU</div>
                            <div class="component-item-name">750W Bronze</div>
                            <div class="component-item-price">$109</div>
                        </div>
                    </div>
                </div>

                <!-- COOLING -->
                <div class="component-section">
                    <div class="component-title">
                        <span class="component-icon">AIR</span> Cooling Solution
                    </div>
                    <div class="component-grid">
                        <div class="component-item selected" onclick="selectComponent(this, 'Cooling', 'Noctua NH-D15', 89)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">AIR</div>
                            <div class="component-item-name">Noctua NH-D15</div>
                            <div class="component-item-price">$89</div>
                        </div>
                        <div class="component-item" onclick="selectComponent(this, 'Cooling', 'AIO 360mm', 149)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">AIR</div>
                            <div class="component-item-name">AIO 360mm</div>
                            <div class="component-item-price">$149</div>
                        </div>
                        <div class="component-item" onclick="selectComponent(this, 'Cooling', 'AIO 280mm', 119)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">AIR</div>
                            <div class="component-item-name">AIO 280mm</div>
                            <div class="component-item-price">$119</div>
                        </div>
                    </div>
                </div>

                <!-- CASE -->
                <div class="component-section">
                    <div class="component-title">
                        <span class="component-icon">CASE</span> PC Case
                    </div>
                    <div class="component-grid">
                        <div class="component-item" onclick="selectComponent(this, 'Case', 'Lian Li Lancool 216', 129)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">CASE</div>
                            <div class="component-item-name">Lian Li Lancool 216</div>
                            <div class="component-item-price">$129</div>
                        </div>
                        <div class="component-item selected" onclick="selectComponent(this, 'Case', 'NZXT H510 Flow', 109)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">CASE</div>
                            <div class="component-item-name">NZXT H510 Flow</div>
                            <div class="component-item-price">$109</div>
                        </div>
                        <div class="component-item" onclick="selectComponent(this, 'Case', 'Fractal Meshify C', 119)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">CASE</div>
                            <div class="component-item-name">Fractal Meshify C</div>
                            <div class="component-item-price">$119</div>
                        </div>
                    </div>
                </div>

                <!-- MONITOR -->
                <div class="component-section">
                    <div class="component-title">
                        <span class="component-icon">MON</span> Monitor
                    </div>
                    <div class="component-grid">
                        <div class="component-item" onclick="selectComponent(this, 'Monitor', '27&quot; 4K OLED', 899)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">MON</div>
                            <div class="component-item-name">27&quot; 4K OLED</div>
                            <div class="component-item-price">$899</div>
                        </div>
                        <div class="component-item selected" onclick="selectComponent(this, 'Monitor', '27&quot; QHD 165Hz', 349)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">MON</div>
                            <div class="component-item-name">27&quot; QHD 165Hz</div>
                            <div class="component-item-price">$349</div>
                        </div>
                        <div class="component-item" onclick="selectComponent(this, 'Monitor', '32&quot; UWQHD', 499)">
                            <div class="checkmark">✓</div>
                            <div class="component-item-icon">MON</div>
                            <div class="component-item-name">32&quot; UWQHD</div>
                            <div class="component-item-price">$499</div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- BUILD SUMMARY -->
            <div class="col-lg-4">
                <div class="build-summary">
                    <h5 style="color: #fff; font-weight: 700; margin-bottom: 20px; text-transform: uppercase;">
                        <i class="fas fa-cube"></i> YOUR BUILD
                    </h5>

                    <div class="summary-item">
                        <span class="summary-label">Processor</span>
                        <span class="summary-value" id="cpu-selected">Intel i9-14900K</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Graphics</span>
                        <span class="summary-value" id="gpu-selected">RTX 4080</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Motherboard</span>
                        <span class="summary-value" id="motherboard-selected">B650 WiFi</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Memory</span>
                        <span class="summary-value" id="ram-selected">32GB DDR5</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Storage</span>
                        <span class="summary-value" id="storage-selected">2TB NVMe</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">PSU</span>
                        <span class="summary-value" id="psu-selected">850W Gold</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Cooling</span>
                        <span class="summary-value" id="cooling-selected">Noctua NH-D15</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Case</span>
                        <span class="summary-value" id="case-selected">NZXT H510 Flow</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Monitor</span>
                        <span class="summary-value" id="monitor-selected">27" QHD 165Hz</span>
                    </div>

                    <div class="build-total">
                        <span>BUILD TOTAL</span>
                        <span class="price" id="build-total">$3,101</span>
                    </div>

                    <button class="btn-add-build" id="addBuildButton" type="button" onclick="addBuildToCart()">
                        <i class="fas fa-shopping-cart"></i> ADD TO CART
                    </button>
                    <div id="buildFeedback" class="mt-3" role="alert" aria-live="polite"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const buildData = {
            CPU: { name: 'Intel i9-14900K', price: 589 },
            GPU: { name: 'RTX 4080', price: 1199 },
            Motherboard: { name: 'B650 WiFi', price: 249 },
            RAM: { name: '32GB DDR5', price: 179 },
            Storage: { name: '2TB NVMe', price: 179 },
            PSU: { name: '850W Gold', price: 159 },
            Cooling: { name: 'Noctua NH-D15', price: 89 },
            Case: { name: 'NZXT H510 Flow', price: 109 },
            Monitor: { name: '27" QHD 165Hz', price: 349 }
        };

        function selectComponent(element, category, name, price) {
            element.parentElement.querySelectorAll('.component-item').forEach(item => {
                item.classList.remove('selected');
            });

            element.classList.add('selected');
            buildData[category] = { name, price };
            document.getElementById(category.toLowerCase() + '-selected').textContent = name;
            updateTotal();
        }

        function updateTotal() {
            let total = 0;
            for (let component in buildData) {
                total += buildData[component].price;
            }
            document.getElementById('build-total').textContent = '$' + total.toLocaleString();
        }

        async function addBuildToCart() {
            const button = document.getElementById('addBuildButton');
            const feedback = document.getElementById('buildFeedback');
            button.disabled = true;
            feedback.textContent = '';

            try {
                const response = await fetch('{{ route('cart.builds.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        components: Object.fromEntries(
                            Object.entries(buildData).map(([category, item]) => [category, item.name])
                        ),
                    }),
                });
                const result = await response.json();
                if (!response.ok) {
                    throw new Error(result.message || 'Unable to add this build to your cart.');
                }

                window.location.href = '/cart';
            } catch (error) {
                feedback.textContent = error.message || 'Unable to add this build to your cart. Please try again.';
                feedback.className = 'mt-3 text-danger';
                button.disabled = false;
            }
        }

        updateTotal();
    </script>
@endsection
