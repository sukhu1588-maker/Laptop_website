<?php

use App\Models\User;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

describe('laptop and cart pages', function () {
    it('shows laptop details for a selected laptop', function () {
        $response = $this->get('/laptops/rog-strix-scar-18');

        $response->assertStatus(200)
            ->assertSee('ROG Strix Scar 18')
            ->assertSee('Processor')
            ->assertSee('Display');
    });

    it('shows the shopping cart page', function () {
        $response = $this->get('/cart');

        $response->assertStatus(200)
            ->assertSee('Your Cart')
            ->assertSee('Order summary')
            ->assertSee('aria-label="Shopping lists"', false)
            ->assertSee('Clear cart')
            ->assertSee('Secure checkout');
    });

    it('shows the saved gear page with cart and wishlist navigation', function () {
        $this->get('/wishlist')
            ->assertSuccessful()
            ->assertSee('Your Wishlist')
            ->assertSee('Your shortlist')
            ->assertSee('Add to cart')
            ->assertSee('stays on this device');
    });

    it('shows the gaming storefront home page and its shopping paths', function () {
        $this->get('/home')
            ->assertSuccessful()
            ->assertSee('Power up your')
            ->assertSee('Shop gaming laptops')
            ->assertSee('Explore gaming gear')
            ->assertSee('Shop by playstyle')
            ->assertSee('Popular laptops')
            ->assertSee('The Arsenal spotlight')
            ->assertSee('data-add-cart=', false)
            ->assertSee('ROG Strix Scar 18');
    });

    it('shows the profile page link in the authenticated mobile navigation', function () {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/home')
            ->assertSuccessful()
            ->assertSee('id="mobileNavPanel"', false)
            ->assertSee('href="'.route('profile.edit').'"', false)
            ->assertSee('>PROFILE</a>', false)
            ->assertSee('>LOGOUT</button>', false);

        $this->actingAs($user)->get(route('profile.edit'))
            ->assertSuccessful()
            ->assertSee('Your profile, your Arsenal.');
    });

    it('adds a validated custom gaming pc build to the server cart', function () {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/peripherals')->assertSuccessful();

        $components = [
            'CPU' => 'Intel i9-14900K',
            'GPU' => 'RTX 4080',
            'Motherboard' => 'B650 WiFi',
            'RAM' => '32GB DDR5',
            'Storage' => '2TB NVMe',
            'PSU' => '850W Gold',
            'Cooling' => 'Noctua NH-D15',
            'Case' => 'NZXT H510 Flow',
            'Monitor' => '27" QHD 165Hz',
        ];

        $response = $this->postJson('/cart/builds', ['components' => $components])
            ->assertSuccessful()
            ->assertJsonPath('message', 'Custom build added to cart.');

        expect(Product::where('name', 'Custom Gaming PC')->count())->toBe(1);
        expect(CartItem::whereBelongsTo($user)->count())->toBe(1);

        $cartResponse = $this->getJson('/cart/data');
        expect($cartResponse->json('items'))->toHaveCount(1);
        $cartResponse
            ->assertSuccessful()
            ->assertJsonPath('items.0.name', 'Custom Gaming PC')
            ->assertJsonPath('items.0.price', 3101)
            ->assertJsonPath('items.0.components.8.value', '27" QHD 165Hz');

        $this->get('/laptops')
            ->assertSuccessful()
            ->assertDontSee('Custom Gaming PC');
    });

    it('rejects custom gaming pc components that are not in the catalog', function () {
        $this->actingAs(User::factory()->create());
        $response = $this->postJson('/cart/builds', [
            'components' => [
                'CPU' => 'Intel i9-14900K',
                'GPU' => 'RTX 5090 at $1',
                'Motherboard' => 'B650 WiFi',
                'RAM' => '32GB DDR5',
                'Storage' => '2TB NVMe',
                'PSU' => '850W Gold',
                'Cooling' => 'Noctua NH-D15',
                'Case' => 'NZXT H510 Flow',
                'Monitor' => '27" QHD 165Hz',
            ],
        ], ['Accept' => 'application/json']);
        expect($response->getStatusCode())->toBe(422);
        expect($response->json('errors'))->toHaveKey('components.GPU');
        expect(Product::where('name', 'Custom Gaming PC')->exists())->toBeFalse();
    });

    it('renders monitor option quotes safely on the gear page', function () {
        $this->get('/peripherals')
            ->assertSuccessful()
            ->assertSee("'27&quot; 4K OLED'", false)
            ->assertSee("'27&quot; QHD 165Hz'", false)
            ->assertSee("'32&quot; UWQHD'", false);
    });

    it('uses the uploaded laptop images for the matching laptop models', function () {
        $response = $this->get('/laptops');

        $response->assertStatus(200)
            ->assertSee('src="'.asset('Images/image  1.png').'"', false)
            ->assertSee('src="'.asset('Images/image 2.png').'"', false)
            ->assertSee('src="'.asset('Images/image 3.png').'"', false)
            ->assertSee('src="'.asset('Images/image 4.png').'"', false);
    });

    it('shows order tracking links and an upgraded tracking page', function () {
        $confirmResponse = $this->get('/checkout/confirm');
        $trackingResponse = $this->get('/orders/track');
        $laptopsResponse = $this->get('/laptops');
        $supportResponse = $this->get('/support');

        $confirmResponse->assertSuccessful()
            ->assertSee('Track Your Order');

        $trackingResponse->assertSuccessful()
            ->assertSee('Track your order')
            ->assertSee('Refresh details')
            ->assertSee('id="refreshTrackingStatus"', false)
            ->assertSee('aria-live="polite"', false)
            ->assertSee('Copy order ID')
            ->assertSee('Shipment milestones are illustrative')
            ->assertSee('Order placed')
            ->assertSee('Payment method')
            ->assertSee('Items ordered')
            ->assertSee('Live carrier updates are not connected');

        $refreshPosition = strpos($trackingResponse->getContent(), 'id="refreshTrackingBtn"');
        $trackingCardPosition = strpos($trackingResponse->getContent(), 'id="trackingCard"');
        expect($refreshPosition)->toBeInt()->toBeLessThan($trackingCardPosition);

        $laptopsResponse->assertSuccessful()
            ->assertSee('TRACK ORDER');

        $supportResponse->assertSuccessful()
            ->assertSee('Track an existing order');
    });

    it('shows cash on delivery as an option without a static address form on the default payment page', function () {
        $response = $this->get('/checkout/payment');

        $response->assertStatus(200)
            ->assertSee('CASH ON DELIVERY')
            ->assertDontSee('billingFullName')
            ->assertDontSee('codAddressForm');
    });

    it('allows a user to reset their password and sign in with the new password', function () {
        $this->withoutMiddleware(PreventRequestForgery::class);
        Notification::fake();

        $this->post('/register', [
            'name' => 'Reset User',
            'email' => 'reset@example.com',
            'password' => 'Old#password1',
            'terms' => '1',
        ])->assertRedirect('/login');

        $user = User::where('email', 'reset@example.com')->firstOrFail();

        $this->from('/forgot-password')->post('/forgot-password', [
            'email' => 'reset@example.com',
        ])->assertRedirect('/forgot-password');

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use (&$token) {
            $token = $notification->token;

            return $token !== null;
        });

        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->assertSuccessful();

        $this->post('/reset-password', [
            'email' => 'reset@example.com',
            'token' => $token,
            'password' => 'New#password123',
            'password_confirmation' => 'New#password123',
        ])->assertRedirect('/login');

        $this->assertTrue(Hash::check('New#password123', $user->fresh()->password));

        $this->post('/login', [
            'email' => 'reset@example.com',
            'password' => 'New#password123',
        ])->assertRedirect('/home');
    });

    it('persists cart changes for an authenticated user', function () {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/laptops/rog-strix-scar-18');
        $product = Product::where('slug', 'rog-strix-scar-18')->firstOrFail();

        $this->actingAs($user)->postJson('/cart/items', [
            'slug' => $product->slug,
            'quantity' => 2,
        ])->assertSuccessful();

        expect(CartItem::whereBelongsTo($user)->whereBelongsTo($product)->value('quantity'))->toBe(2);

        $this->actingAs($user)->patchJson('/cart/items/'.$product->slug, ['delta' => -1])->assertSuccessful();
        expect(CartItem::whereBelongsTo($user)->whereBelongsTo($product)->value('quantity'))->toBe(1);

        $this->actingAs($user)->getJson('/cart/data')
            ->assertSuccessful()
            ->assertJsonPath('items.0.slug', $product->slug);

        $this->actingAs($user)->deleteJson('/cart/items/'.$product->slug)->assertSuccessful();
        expect(CartItem::whereBelongsTo($user)->whereBelongsTo($product)->exists())->toBeFalse();
    });
});
