<?php

use App\Models\User;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

$passwordRules = [
    'string',
    'min:8',
    'max:16',
    'regex:/^(?=.*[0-9])(?=.*[^A-Za-z0-9]).+$/',
];
$nameRules = [
    'required',
    'string',
    'min:2',
    'max:255',
    'regex:/^[\pL\pM]+(?:[ \'-][\pL\pM]+)*$/u',
];
$passwordErrorMessages = [
    'password.regex' => 'The password must include at least one number and one special character.',
    'name.regex' => 'The name may only contain letters, spaces, apostrophes, and hyphens.',
];

$arsenalLaptops = [
    'rog-strix-scar-18' => [
        'slug' => 'rog-strix-scar-18',
        'name' => 'ROG Strix Scar 18',
        'price' => 1499.50,
        'priceLabel' => '$1,499.50',
        'description' => 'A monster gaming laptop crafted for elite performance and thermal control.',
        'specs' => [
            ['label' => 'Processor', 'value' => 'Intel Core Ultra 9 290HX Plus 2.7GHz'],
            ['label' => 'Graphics', 'value' => 'NVIDIA GeForce RTX 5090 24GB GDDR7'],
            ['label' => 'Display', 'value' => '18-inch 4K Nebula Display'],
            ['label' => 'Memory', 'value' => '64GB DDR5 RAM'],
            ['label' => 'Storage', 'value' => '2TB PCIe 4.0 NVMe M.2 SSD'],
            ['label' => 'Battery', 'value' => '90Wh with 330W charger'],
            ['label' => 'Ports', 'value' => 'Thunderbolt 4, HDMI 2.1, USB-C, USB-A'],
        ],
    ],
    'razer-blade-16' => [
        'slug' => 'razer-blade-16',
        'name' => 'Razer Blade 16',
        'price' => 2799,
        'priceLabel' => '$2,799',
        'description' => 'A premium creator-focused laptop with stunning visuals and great portability.',
        'specs' => [
            ['label' => 'Processor', 'value' => 'AMD Ryzen 9 7940HS'],
            ['label' => 'Graphics', 'value' => 'NVIDIA RTX 4070'],
            ['label' => 'Display', 'value' => '16-inch 4K OLED 120Hz'],
            ['label' => 'Memory', 'value' => '32GB LPDDR5X'],
            ['label' => 'Storage', 'value' => '1TB NVMe SSD'],
            ['label' => 'Battery', 'value' => '80Wh'],
            ['label' => 'Ports', 'value' => 'USB-C, HDMI 2.1, Thunderbolt 4'],
        ],
    ],
    'alienware-m18' => [
        'slug' => 'alienware-m18',
        'name' => 'Alienware m18',
        'price' => 2499,
        'priceLabel' => '$2,499',
        'description' => 'An aggressive gaming laptop packed with power and airflow.',
        'specs' => [
            ['label' => 'Processor', 'value' => 'Intel Core i7-13700HX'],
            ['label' => 'Graphics', 'value' => 'NVIDIA RTX 4070'],
            ['label' => 'Display', 'value' => '18-inch FHD 165Hz'],
            ['label' => 'Memory', 'value' => '16GB DDR5'],
            ['label' => 'Storage', 'value' => '1TB SSD'],
            ['label' => 'Battery', 'value' => '87Wh'],
            ['label' => 'Ports', 'value' => 'USB-C, HDMI 2.1, Ethernet'],
        ],
    ],
    'asus-tuf-gaming-a15' => [
        'slug' => 'asus-tuf-gaming-a15',
        'name' => 'ASUS TUF Gaming A15',
        'price' => 899,
        'priceLabel' => '$899',
        'description' => 'Balanced durability and gaming power for daily battlefield performance.',
        'specs' => [
            ['label' => 'Processor', 'value' => 'AMD Ryzen 7 7735HS'],
            ['label' => 'Graphics', 'value' => 'NVIDIA RTX 3050'],
            ['label' => 'Display', 'value' => '15.6-inch FHD 144Hz'],
            ['label' => 'Memory', 'value' => '16GB DDR5'],
            ['label' => 'Storage', 'value' => '512GB NVMe SSD'],
            ['label' => 'Battery', 'value' => '90Wh with fast charge'],
            ['label' => 'Ports', 'value' => 'USB-C, USB-A, HDMI 2.1, RJ45'],
        ],
    ],
    'msi-stealth-14' => [
        'slug' => 'msi-stealth-14',
        'name' => 'MSI Stealth 14',
        'price' => 1899,
        'priceLabel' => '$1,899',
        'description' => 'A sleek creator laptop that keeps gaming punch without the bulk.',
        'specs' => [
            ['label' => 'Processor', 'value' => 'Intel Core i7-13700H'],
            ['label' => 'Graphics', 'value' => 'NVIDIA RTX 4060'],
            ['label' => 'Display', 'value' => '14-inch QHD 165Hz'],
            ['label' => 'Memory', 'value' => '32GB DDR5'],
            ['label' => 'Storage', 'value' => '1TB SSD'],
            ['label' => 'Battery', 'value' => '72Wh'],
            ['label' => 'Ports', 'value' => '2x USB-C, HDMI 2.1, USB-A'],
        ],
    ],
    'lenovo-legion-5-pro' => [
        'slug' => 'lenovo-legion-5-pro',
        'name' => 'Lenovo Legion 5 Pro',
        'price' => 1599,
        'priceLabel' => '$1,599',
        'description' => 'Ultra-smooth gaming on a large, bright display with strong value.',
        'specs' => [
            ['label' => 'Processor', 'value' => 'AMD Ryzen 7 7840HS'],
            ['label' => 'Graphics', 'value' => 'NVIDIA RTX 4060'],
            ['label' => 'Display', 'value' => '16-inch 2.5K 165Hz'],
            ['label' => 'Memory', 'value' => '16GB DDR5'],
            ['label' => 'Storage', 'value' => '1TB SSD'],
            ['label' => 'Battery', 'value' => '80Wh'],
            ['label' => 'Ports', 'value' => 'USB-C, HDMI 2.1, Ethernet'],
        ],
    ],
    'aorus-17x' => [
        'slug' => 'aorus-17x',
        'name' => 'AORUS 17X',
        'price' => 2599,
        'priceLabel' => '$2,599',
        'description' => 'An aggressive performance laptop tuned for high-frame competitive gaming.',
        'specs' => [
            ['label' => 'Processor', 'value' => 'Intel Core i9-13980HX'],
            ['label' => 'Graphics', 'value' => 'NVIDIA RTX 4080'],
            ['label' => 'Display', 'value' => '17.3-inch QHD 240Hz'],
            ['label' => 'Memory', 'value' => '32GB DDR5'],
            ['label' => 'Storage', 'value' => '2TB SSD'],
            ['label' => 'Battery', 'value' => '99Wh'],
            ['label' => 'Ports', 'value' => 'Thunderbolt 4, HDMI 2.1, USB-A'],
        ],
    ],
    'hp-omen-17' => [
        'slug' => 'hp-omen-17',
        'name' => 'HP Omen 17',
        'price' => 2199,
        'priceLabel' => '$2,199',
        'description' => 'A giant-screen laptop built for immersive gaming and heavy workloads.',
        'specs' => [
            ['label' => 'Processor', 'value' => 'Intel Core i7-13700HX'],
            ['label' => 'Graphics', 'value' => 'NVIDIA RTX 4070'],
            ['label' => 'Display', 'value' => '17.3-inch QHD 240Hz'],
            ['label' => 'Memory', 'value' => '32GB DDR5'],
            ['label' => 'Storage', 'value' => '1TB SSD'],
            ['label' => 'Battery', 'value' => '83Wh'],
            ['label' => 'Ports', 'value' => 'USB-C, HDMI 2.1, Ethernet, SD'],
        ],
    ],
    'predator-helios-16' => [
        'slug' => 'predator-helios-16',
        'name' => 'Predator Helios 16',
        'price' => 2099,
        'priceLabel' => '$2,099',
        'description' => 'A bold, cooling-focused gaming laptop with rich RGB energy.',
        'specs' => [
            ['label' => 'Processor', 'value' => 'Intel Core i7-13700HX'],
            ['label' => 'Graphics', 'value' => 'NVIDIA RTX 4060'],
            ['label' => 'Display', 'value' => '16-inch QHD 240Hz'],
            ['label' => 'Memory', 'value' => '16GB DDR5'],
            ['label' => 'Storage', 'value' => '1TB SSD'],
            ['label' => 'Battery', 'value' => '90Wh'],
            ['label' => 'Ports', 'value' => 'USB-C, HDMI 2.1, USB-A, Ethernet'],
        ],
    ],
    'zenbook-pro-16' => [
        'slug' => 'zenbook-pro-16',
        'name' => 'Zenbook Pro 16',
        'price' => 1799,
        'priceLabel' => '$1,799',
        'description' => 'Premium creator performance with a stunning OLED visual experience.',
        'specs' => [
            ['label' => 'Processor', 'value' => 'AMD Ryzen 9 8945HS'],
            ['label' => 'Graphics', 'value' => 'NVIDIA RTX 4060'],
            ['label' => 'Display', 'value' => '16-inch 3.2K OLED 120Hz'],
            ['label' => 'Memory', 'value' => '32GB LPDDR5X'],
            ['label' => 'Storage', 'value' => '1TB SSD'],
            ['label' => 'Battery', 'value' => '78Wh'],
            ['label' => 'Ports', 'value' => 'Thunderbolt 4, HDMI 2.1, USB-A'],
        ],
    ],
    'microsoft-surface-laptop-studio' => [
        'slug' => 'microsoft-surface-laptop-studio',
        'name' => 'Surface Laptop Studio',
        'price' => 1699,
        'priceLabel' => '$1,699',
        'description' => 'Creative flexibility and premium finish with strong all-round power.',
        'specs' => [
            ['label' => 'Processor', 'value' => 'Intel Core i7-13700H'],
            ['label' => 'Graphics', 'value' => 'NVIDIA RTX 4050'],
            ['label' => 'Display', 'value' => '14.4-inch 2400x1600'],
            ['label' => 'Memory', 'value' => '32GB LPDDR5'],
            ['label' => 'Storage', 'value' => '1TB SSD'],
            ['label' => 'Battery', 'value' => '58Wh'],
            ['label' => 'Ports', 'value' => 'USB-C, USB-A, Surface Connect'],
        ],
    ],
    'dell-xps-17' => [
        'slug' => 'dell-xps-17',
        'name' => 'Dell XPS 17',
        'price' => 2299,
        'priceLabel' => '$2,299',
        'description' => 'A premium workstation-like laptop for creators and multitaskers.',
        'specs' => [
            ['label' => 'Processor', 'value' => 'Intel Core i9-13900H'],
            ['label' => 'Graphics', 'value' => 'NVIDIA RTX 4060'],
            ['label' => 'Display', 'value' => '17-inch 4K UHD+'],
            ['label' => 'Memory', 'value' => '32GB DDR5'],
            ['label' => 'Storage', 'value' => '1TB SSD'],
            ['label' => 'Battery', 'value' => '97Wh'],
            ['label' => 'Ports', 'value' => 'USB-C, HDMI 2.1, SD card'],
        ],
    ],
    'asus-zenbook-duo' => [
        'slug' => 'asus-zenbook-duo',
        'name' => 'ASUS Zenbook Duo',
        'price' => 1999,
        'priceLabel' => '$1,999',
        'description' => 'Dual-screen productivity built for creators and multitaskers.',
        'specs' => [
            ['label' => 'Processor', 'value' => 'Intel Core i7-13700H'],
            ['label' => 'Graphics', 'value' => 'Intel Iris Xe'],
            ['label' => 'Display', 'value' => '14.6-inch dual 2.8K'],
            ['label' => 'Memory', 'value' => '32GB LPDDR5'],
            ['label' => 'Storage', 'value' => '1TB SSD'],
            ['label' => 'Battery', 'value' => '75Wh'],
            ['label' => 'Ports', 'value' => 'USB-C, HDMI, SD card'],
        ],
    ],
    'gigabyte-aero-16' => [
        'slug' => 'gigabyte-aero-16',
        'name' => 'GIGABYTE Aero 16',
        'price' => 1849,
        'priceLabel' => '$1,849',
        'description' => 'Creator-grade visuals and power in a lightweight, portable frame.',
        'specs' => [
            ['label' => 'Processor', 'value' => 'Intel Core i7-13700H'],
            ['label' => 'Graphics', 'value' => 'NVIDIA RTX 4060'],
            ['label' => 'Display', 'value' => '16-inch 2560x1600 240Hz'],
            ['label' => 'Memory', 'value' => '32GB DDR5'],
            ['label' => 'Storage', 'value' => '1TB SSD'],
            ['label' => 'Battery', 'value' => '94Wh'],
            ['label' => 'Ports', 'value' => 'USB-C, HDMI 2.1, USB-A'],
        ],
    ],
    'acer-predator-triton-17' => [
        'slug' => 'acer-predator-triton-17',
        'name' => 'Acer Predator Triton 17',
        'price' => 2399,
        'priceLabel' => '$2,399',
        'description' => 'A sleek, low-profile gaming laptop with premium thermal performance.',
        'specs' => [
            ['label' => 'Processor', 'value' => 'Intel Core i9-13900H'],
            ['label' => 'Graphics', 'value' => 'NVIDIA RTX 4080'],
            ['label' => 'Display', 'value' => '17.3-inch QHD 240Hz'],
            ['label' => 'Memory', 'value' => '32GB DDR5'],
            ['label' => 'Storage', 'value' => '2TB SSD'],
            ['label' => 'Battery', 'value' => '99Wh'],
            ['label' => 'Ports', 'value' => 'USB-C, HDMI, SD card'],
        ],
    ],
    'razer-blade-14' => [
        'slug' => 'razer-blade-14',
        'name' => 'Razer Blade 14',
        'price' => 1999,
        'priceLabel' => '$1,999',
        'description' => 'Portable gaming power wrapped in an ultra-clean aluminum shell.',
        'specs' => [
            ['label' => 'Processor', 'value' => 'AMD Ryzen 9 7940HS'],
            ['label' => 'Graphics', 'value' => 'NVIDIA RTX 4060'],
            ['label' => 'Display', 'value' => '14-inch QHD 165Hz'],
            ['label' => 'Memory', 'value' => '16GB LPDDR5X'],
            ['label' => 'Storage', 'value' => '1TB SSD'],
            ['label' => 'Battery', 'value' => '72Wh'],
            ['label' => 'Ports', 'value' => 'USB-C, HDMI 2.1, USB-A'],
        ],
    ],
    'lenovo-yogapro-7' => [
        'slug' => 'lenovo-yogapro-7',
        'name' => 'Lenovo Yoga Pro 7',
        'price' => 1499,
        'priceLabel' => '$1,499',
        'description' => 'Blurred line between creativity and gaming with premium battery life.',
        'specs' => [
            ['label' => 'Processor', 'value' => 'AMD Ryzen 7 7840HS'],
            ['label' => 'Graphics', 'value' => 'NVIDIA RTX 4050'],
            ['label' => 'Display', 'value' => '14.5-inch 2.8K OLED'],
            ['label' => 'Memory', 'value' => '16GB DDR5'],
            ['label' => 'Storage', 'value' => '1TB SSD'],
            ['label' => 'Battery', 'value' => '75Wh'],
            ['label' => 'Ports', 'value' => 'USB-C, HDMI 2.1, USB-A'],
        ],
    ],
    'acer-nitro-5' => [
        'slug' => 'acer-nitro-5',
        'name' => 'Acer Nitro 5',
        'price' => 1099,
        'priceLabel' => '$1,099',
        'description' => 'High value gaming power for serious sessions without the premium price tag.',
        'specs' => [
            ['label' => 'Processor', 'value' => 'Intel Core i5-13420H'],
            ['label' => 'Graphics', 'value' => 'NVIDIA RTX 4050'],
            ['label' => 'Display', 'value' => '15.6-inch FHD 165Hz'],
            ['label' => 'Memory', 'value' => '16GB DDR5'],
            ['label' => 'Storage', 'value' => '1TB SSD'],
            ['label' => 'Battery', 'value' => '57Wh'],
            ['label' => 'Ports', 'value' => 'USB-C, USB-A, HDMI 2.1'],
        ],
    ],
    'asus-vivobook-s-16' => [
        'slug' => 'asus-vivobook-s-16',
        'name' => 'ASUS Vivobook S 16',
        'price' => 1199,
        'priceLabel' => '$1,199',
        'description' => 'A sleek everyday laptop with enough power for creative workloads and gaming.',
        'specs' => [
            ['label' => 'Processor', 'value' => 'AMD Ryzen 7 7735HS'],
            ['label' => 'Graphics', 'value' => 'NVIDIA RTX 2050'],
            ['label' => 'Display', 'value' => '16-inch 2.5K 120Hz'],
            ['label' => 'Memory', 'value' => '16GB DDR5'],
            ['label' => 'Storage', 'value' => '1TB SSD'],
            ['label' => 'Battery', 'value' => '63Wh'],
            ['label' => 'Ports', 'value' => 'USB-C, HDMI, USB-A'],
        ],
    ],
    'pc-specialist-vortex' => [
        'slug' => 'pc-specialist-vortex',
        'name' => 'PC Specialist Vortex',
        'price' => 1899,
        'priceLabel' => '$1,899',
        'description' => 'Custom high-performance setup tailored for serious gaming and editing.',
        'specs' => [
            ['label' => 'Processor', 'value' => 'Intel Core i7-13700H'],
            ['label' => 'Graphics', 'value' => 'NVIDIA RTX 4070'],
            ['label' => 'Display', 'value' => '15.6-inch QHD 240Hz'],
            ['label' => 'Memory', 'value' => '32GB DDR5'],
            ['label' => 'Storage', 'value' => '1TB SSD'],
            ['label' => 'Battery', 'value' => '90Wh'],
            ['label' => 'Ports', 'value' => 'USB-C, HDMI 2.1, Ethernet'],
        ],
    ],
    'msi-gp66' => [
        'slug' => 'msi-gp66',
        'name' => 'MSI GP66',
        'price' => 1449,
        'priceLabel' => '$1,449',
        'description' => 'Compact gaming performance with strong thermal control and a clean look.',
        'specs' => [
            ['label' => 'Processor', 'value' => 'Intel Core i7-12700H'],
            ['label' => 'Graphics', 'value' => 'NVIDIA RTX 3060'],
            ['label' => 'Display', 'value' => '15.6-inch FHD 144Hz'],
            ['label' => 'Memory', 'value' => '16GB DDR4'],
            ['label' => 'Storage', 'value' => '1TB SSD'],
            ['label' => 'Battery', 'value' => '62Wh'],
            ['label' => 'Ports', 'value' => 'USB-C, HDMI, USB-A'],
        ],
    ],
    'asus-rog-flow-z13' => [
        'slug' => 'asus-rog-flow-z13',
        'name' => 'ROG Flow Z13',
        'price' => 1599,
        'priceLabel' => '$1,599',
        'description' => 'A 2-in-1 gaming tablet that pushes portability and power forward.',
        'specs' => [
            ['label' => 'Processor', 'value' => 'Intel Core i9-13900H'],
            ['label' => 'Graphics', 'value' => 'NVIDIA RTX 4050'],
            ['label' => 'Display', 'value' => '13.4-inch 2.5K 165Hz'],
            ['label' => 'Memory', 'value' => '16GB LPDDR5'],
            ['label' => 'Storage', 'value' => '1TB SSD'],
            ['label' => 'Battery', 'value' => '56Wh'],
            ['label' => 'Ports', 'value' => 'USB-C, HDMI, SD card'],
        ],
    ],
    'alienware-x14' => [
        'slug' => 'alienware-x14',
        'name' => 'Alienware x14',
        'price' => 1999,
        'priceLabel' => '$1,999',
        'description' => 'Ultra-portable performance with aggressive design and excellent cooling.',
        'specs' => [
            ['label' => 'Processor', 'value' => 'Intel Core i7-13700H'],
            ['label' => 'Graphics', 'value' => 'NVIDIA RTX 4060'],
            ['label' => 'Display', 'value' => '14-inch QHD 165Hz'],
            ['label' => 'Memory', 'value' => '16GB DDR5'],
            ['label' => 'Storage', 'value' => '1TB SSD'],
            ['label' => 'Battery', 'value' => '80Wh'],
            ['label' => 'Ports', 'value' => 'USB-C, HDMI 2.1, USB-A'],
        ],
    ],
];

$gamingPcComponents = [
    'CPU' => [
        'Intel i9-14900K' => 589,
        'AMD Ryzen 9 7950X' => 549,
        'Intel i7-14700K' => 399,
        'AMD Ryzen 7 7700X' => 329,
    ],
    'GPU' => [
        'RTX 4090' => 1899,
        'RTX 4080' => 1199,
        'RTX 4070' => 799,
        'RTX 4060 Ti' => 499,
    ],
    'Motherboard' => [
        'X670E Extreme' => 699,
        'B650 WiFi' => 249,
        'Z790 Gaming' => 389,
        'X570 Creator' => 329,
    ],
    'RAM' => [
        '64GB DDR5' => 349,
        '32GB DDR5' => 179,
        '16GB DDR5' => 99,
    ],
    'Storage' => [
        '4TB NVMe' => 399,
        '2TB NVMe' => 179,
        '1TB NVMe' => 89,
    ],
    'PSU' => [
        '1200W Gold' => 229,
        '850W Gold' => 159,
        '750W Bronze' => 109,
    ],
    'Cooling' => [
        'Noctua NH-D15' => 89,
        'AIO 360mm' => 149,
        'AIO 280mm' => 119,
    ],
    'Case' => [
        'Lian Li Lancool 216' => 129,
        'NZXT H510 Flow' => 109,
        'Fractal Meshify C' => 119,
    ],
    'Monitor' => [
        '27" 4K OLED' => 899,
        '27" QHD 165Hz' => 349,
        '32" UWQHD' => 499,
    ],
];

$syncProducts = function () use ($arsenalLaptops): array {
    $catalog = array_map(static fn (array $laptop): array => [
        'slug' => $laptop['slug'],
        'name' => $laptop['name'],
        'price' => (float) $laptop['price'],
        'priceLabel' => $laptop['priceLabel'],
        'description' => $laptop['description'],
        'specs' => $laptop['specs'],
    ], array_values($arsenalLaptops));

    $catalogBySlug = array_column($catalog, null, 'slug');

    try {
        $timestamp = now();
        $rows = array_map(static fn (array $laptop): array => [
            'slug' => $laptop['slug'],
            'name' => $laptop['name'],
            'price' => $laptop['price'],
            'price_label' => $laptop['priceLabel'],
            'description' => $laptop['description'],
            'specs' => json_encode($laptop['specs'], JSON_THROW_ON_ERROR),
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ], array_values($arsenalLaptops));

        Product::upsert($rows, ['slug'], ['name', 'price', 'price_label', 'description', 'specs', 'updated_at']);

        return Product::query()
            ->whereIn('slug', array_keys($arsenalLaptops))
            ->get()
            ->mapWithKeys(fn (Product $product): array => [
                $product->slug => $product->toCatalogArray(),
            ])->all();
    } catch (\Throwable $exception) {
        return $catalogBySlug;
    }
};

$cartQuery = function (Request $request) {
    return CartItem::query()
        ->with('product')
        ->when($request->user(),
            fn ($query) => $query->where('user_id', $request->user()->id),
            fn ($query) => $query->where('session_id', $request->session()->getId()))
        ->orderBy('id');
};

Route::get('/', function () {
    return view('index');
})->name('register');

Route::get('/register', function () {
    return view('index');
});

Route::middleware('guest')->group(function () use ($passwordRules, $passwordErrorMessages) {
    Route::get('/login', function () {
        return view('Login');
    })->name('login');

    Route::post('/login', function (Request $request) use ($passwordRules, $passwordErrorMessages) {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => array_merge(['required'], $passwordRules),
        ], $passwordErrorMessages);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('home'));
        }

        return back()->withErrors([
            'email' => 'These credentials do not match our records.',
        ])->onlyInput('email');
    });

    Route::get('/forgot-password', function () {
        return view('forgot-password');
    })->name('password.request');

    Route::post('/forgot-password', function (Request $request) {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        try {
            Password::sendResetLink(['email' => $data['email']]);
        } catch (TransportExceptionInterface $exception) {
            Log::error('Password reset email delivery failed.', [
                'exception' => $exception,
            ]);

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'We could not send the password reset email right now. Please try again later.',
                ]);
        }

        return back()->with('status', 'If an account exists for that address, a password reset link has been sent.');
    })->name('password.email')->middleware('throttle:5,1');

    Route::get('/reset-password/{token}', function (Request $request, string $token) {
        return view('forgot-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    })->name('password.reset');

    Route::post('/reset-password', function (Request $request) use ($passwordRules, $passwordErrorMessages) {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'max:255'],
            'password' => array_merge(['required', 'confirmed'], $passwordRules),
        ], $passwordErrorMessages);

        $status = Password::reset(
            $data,
            function (User $user, string $password): void {
                $user->password = $password;
                $user->setRememberToken(Str::random(60));
                $user->save();
                event(new PasswordReset($user));
            },
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', 'Password updated successfully. You can now sign in.');
        }

        return back()->withErrors([
            'email' => __($status),
        ]);
    })->name('password.update')->middleware('throttle:5,1');
});

Route::get('/home', function () use ($syncProducts) {
    $arsenalLaptops = $syncProducts();
    $homeCategories = [
        [
            'key' => 'high-performance',
            'label' => 'High Performance',
            'laptops' => array_slice($arsenalLaptops, 0, 5),
        ],
        [
            'key' => 'thin-light',
            'label' => 'Thin & Light',
            'laptops' => [
                $arsenalLaptops['razer-blade-16'],
                $arsenalLaptops['msi-stealth-14'],
                $arsenalLaptops['zenbook-pro-16'],
                $arsenalLaptops['gigabyte-aero-16'],
                $arsenalLaptops['razer-blade-14'],
            ],
        ],
        [
            'key' => 'creators',
            'label' => 'Creators',
            'laptops' => [
                $arsenalLaptops['razer-blade-16'],
                $arsenalLaptops['zenbook-pro-16'],
                $arsenalLaptops['microsoft-surface-laptop-studio'],
                $arsenalLaptops['dell-xps-17'],
                $arsenalLaptops['lenovo-yogapro-7'],
            ],
        ],
        [
            'key' => 'budget-gaming',
            'label' => 'Budget Gaming',
            'laptops' => [
                $arsenalLaptops['asus-tuf-gaming-a15'],
                $arsenalLaptops['acer-nitro-5'],
                $arsenalLaptops['msi-gp66'],
                $arsenalLaptops['asus-vivobook-s-16'],
                $arsenalLaptops['lenovo-legion-5-pro'],
            ],
        ],
    ];

    return view('home', [
        'categories' => $homeCategories,
        'laptops' => $arsenalLaptops,
    ]);
})->name('home');

Route::middleware('auth')->group(function () use ($passwordRules, $passwordErrorMessages, $nameRules) {
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');

    Route::get('/profile', function () {
        return view('profile');
    })->name('profile.edit');

    Route::post('/profile', function (Request $request) use ($passwordRules, $passwordErrorMessages, $nameRules) {
        $user = $request->user();

        $data = $request->validate([
            'name' => $nameRules,
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => array_merge(['nullable', 'confirmed'], $passwordRules),
            'avatar' => ['nullable', 'image', 'max:2048'],
        ], $passwordErrorMessages);

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->phone = $data['phone'] ?? $user->phone;

        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        $user->save();

        return back()->with('status', 'Profile updated successfully.');
    })->name('profile.update');
});

Route::post('/register', function (Request $request) use ($passwordRules, $passwordErrorMessages, $nameRules) {
    $data = $request->validate([
        'name' => $nameRules,
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => array_merge(['required'], $passwordRules),
        'terms' => ['accepted'],
    ], $passwordErrorMessages);

    User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password']),
    ]);

    return redirect()->route('login')->with('status', 'Account created successfully. Please sign in.');
});


Route::get('/laptops', function (Request $request) use ($syncProducts) {
    $arsenalLaptops = $syncProducts();
    $search = trim((string) $request->query('search', ''));
    $category = (string) $request->query('category', 'all');
    $maxPrice = (int) $request->query('max_price', 0);

    $laptops = array_filter($arsenalLaptops, function (array $laptop) use ($search, $category, $maxPrice): bool {
        $searchable = strtolower($laptop['name'].' '.$laptop['description'].' '.implode(' ', array_column($laptop['specs'], 'value')));
        $matchesSearch = $search === '' || str_contains($searchable, strtolower($search));
        $matchesPrice = $maxPrice === 0 || $laptop['price'] <= $maxPrice;
        $matchesCategory = $category === 'all'
            || ($category === 'budget-gaming' && $laptop['price'] < 1500)
            || ($category === 'thin-light' && str_contains(strtolower($laptop['specs'][2]['value']), '14-inch'))
            || ($category === 'creators' && str_contains(strtolower($laptop['description']), 'creator'))
            || ($category === 'high-performance' && $laptop['price'] >= 2000);

        return $matchesSearch && $matchesPrice && $matchesCategory;
    });

    return view('laptops', [
        'laptops' => $laptops,
        'filters' => compact('search', 'category', 'maxPrice'),
    ]);
})->name('laptops');

Route::get('/laptops/{slug}', function ($slug) use ($syncProducts) {
    $arsenalLaptops = $syncProducts();
    if (! isset($arsenalLaptops[$slug])) {
        abort(404);
    }

    return view('laptop-details', ['laptop' => $arsenalLaptops[$slug]]);
})->name('laptop.details');

Route::get('/peripherals', function () { return view('peripherals'); })->name('peripherals');
Route::get('/about', function () { return view('about'); })->name('about');
Route::get('/support', function () { return view('support'); })->name('support');
Route::get('/cart', function () { return view('cart'); })->name('cart');
Route::get('/cart/data', function (Request $request) use ($cartQuery) {
    return response()->json([
        'items' => $cartQuery($request)->get()->map(fn (CartItem $item): array => [
            'slug' => $item->product->slug,
            'name' => $item->product->name,
            'price' => (float) $item->product->price,
            'priceLabel' => $item->product->price_label,
            'quantity' => $item->quantity,
            'components' => $item->product->specs['components'] ?? [],
        ]),
    ]);
})->name('cart.data');
Route::post('/cart/items', function (Request $request) use ($cartQuery) {
    $data = $request->validate([
        'slug' => ['required', 'string', 'exists:products,slug'],
        'quantity' => ['required', 'integer', 'min:1', 'max:99'],
    ]);
    $product = Product::where('slug', $data['slug'])->firstOrFail();
    $item = $cartQuery($request)->where('product_id', $product->id)->first();
    $owner = $request->user()
        ? ['user_id' => $request->user()->id, 'session_id' => null]
        : ['user_id' => null, 'session_id' => $request->session()->getId()];

    if ($item) {
        $item->increment('quantity', $data['quantity']);
    } else {
        CartItem::create($owner + ['product_id' => $product->id, 'quantity' => $data['quantity']]);
    }

    return response()->json(['message' => 'Cart updated.']);
})->name('cart.items.store');
Route::post('/cart/builds', function (Request $request) use ($cartQuery, $gamingPcComponents) {
    $categories = array_keys($gamingPcComponents);
    $componentRules = array_combine($categories, array_map(
        fn (string $category): array => ['required', 'string', Rule::in(array_keys($gamingPcComponents[$category]))],
        $categories,
    ));
    $data = $request->validate([
        'components' => ['required', 'array:'.implode(',', $categories)],
        ...array_combine(
            array_map(fn (string $category): string => 'components.'.$category, $categories),
            array_values($componentRules),
        ),
    ]);

    $selectedComponents = $data['components'];
    $total = array_sum(array_map(
        fn (string $category, string $name): int => $gamingPcComponents[$category][$name],
        array_keys($selectedComponents),
        array_values($selectedComponents),
    ));
    $slug = 'custom-gaming-pc-'.substr(hash('sha256', json_encode($selectedComponents, JSON_THROW_ON_ERROR)), 0, 16);
    $product = Product::firstOrCreate(
        ['slug' => $slug],
        [
            'name' => 'Custom Gaming PC',
            'price' => $total,
            'price_label' => '$'.number_format($total),
            'description' => 'Custom gaming PC build.',
            'specs' => [
                'components' => array_map(
                    fn (string $category, string $name): array => ['label' => $category, 'value' => $name],
                    array_keys($selectedComponents),
                    array_values($selectedComponents),
                ),
            ],
        ],
    );

    $item = $cartQuery($request)->where('product_id', $product->id)->first();
    $owner = $request->user()
        ? ['user_id' => $request->user()->id, 'session_id' => null]
        : ['user_id' => null, 'session_id' => $request->session()->getId()];

    if ($item) {
        $item->increment('quantity');
    } else {
        CartItem::create($owner + ['product_id' => $product->id, 'quantity' => 1]);
    }

    return response()->json(['message' => 'Custom build added to cart.', 'slug' => $product->slug]);
})->name('cart.builds.store');
Route::patch('/cart/items/{slug}', function (Request $request, string $slug) use ($cartQuery) {
    $data = $request->validate(['delta' => ['required', 'integer', 'between:-99,99']]);
    $item = $cartQuery($request)->whereHas('product', fn ($query) => $query->where('slug', $slug))->firstOrFail();
    $quantity = $item->quantity + $data['delta'];
    $quantity > 0 ? $item->update(['quantity' => min($quantity, 99)]) : $item->delete();

    return response()->json(['message' => 'Cart updated.']);
})->name('cart.items.update');
Route::delete('/cart/items/{slug}', function (Request $request, string $slug) use ($cartQuery) {
    $cartQuery($request)->whereHas('product', fn ($query) => $query->where('slug', $slug))->delete();

    return response()->json(['message' => 'Item removed.']);
})->name('cart.items.destroy');
Route::delete('/cart', function (Request $request) use ($cartQuery) {
    $cartQuery($request)->delete();

    return response()->json(['message' => 'Cart cleared.']);
})->name('cart.destroy');
Route::get('/checkout/payment', function () { return view('payment'); })->name('checkout.payment');
Route::get('/checkout/address', function () { return view('address'); })->name('checkout.address');
Route::get('/checkout/confirm', function () { return view('confirm-order'); })->name('checkout.confirm');
Route::get('/orders/track', function () { return view('order-tracking'); })->name('orders.track');
Route::get('/wishlist', function () { return view('cart'); })->name('wishlist');