<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Symfony\Component\Mailer\Exception\TransportException;

test('registration accepts passwords at the length limits', function (string $password) {
    $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => $password,
        'terms' => '1',
    ])->assertRedirect(route('login'));

    $user = User::where('email', 'test@example.com')->firstOrFail();

    expect(Hash::check($password, $user->password))->toBeTrue();
})->with([
    'minimum length' => 'Aa#12345',
    'maximum length' => 'Aa#1234567890123',
]);

test('registration accepts names with at least two letters and supported separators', function (string $name) {
    $this->post('/register', [
        'name' => $name,
        'email' => 'test@example.com',
        'password' => 'Aa#12345',
        'terms' => '1',
    ])->assertRedirect(route('login'));

    expect(User::where('email', 'test@example.com')->value('name'))->toBe($name);
})->with([
    'two letters' => 'Jo',
    'hyphenated name' => 'Jean-Luc Picard',
    'apostrophe and accent' => "Zoë O'Neil",
]);

test('registration rejects names shorter than two characters or containing numbers', function (string $name) {
    $this->post('/register', [
        'name' => $name,
        'email' => 'test@example.com',
        'password' => 'Aa#12345',
        'terms' => '1',
    ])->assertSessionHasErrors('name');

    $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
})->with([
    'one character' => 'J',
    'contains numbers' => 'Gamer7',
    'only punctuation' => '--',
]);

test('registration and login reject malformed email addresses', function () {
    $this->post('/register', [
        'name' => 'Test User',
        'email' => 'not-an-email',
        'password' => 'Aa#12345',
        'terms' => '1',
    ])->assertSessionHasErrors('email');

    $this->post('/login', [
        'email' => 'not-an-email',
        'password' => 'Aa#12345',
    ])->assertSessionHasErrors('email');
});

test('registration and login use styled server validation messages', function () {
    $this->get('/')
        ->assertSuccessful()
        ->assertSee('<form action="/register" method="POST" novalidate>', false);

    $this->followingRedirects()->from('/')->post('/register', [
        'name' => 'A1',
        'email' => 'bad-email',
        'password' => 'short',
        'terms' => '1',
    ])->assertSuccessful()
        ->assertSee('The name may only contain letters, spaces', false)
        ->assertSee('field-error', false)
        ->assertSee('is-invalid', false);

    $this->get('/login')
        ->assertSuccessful()
        ->assertSee('method="POST" novalidate', false);
});

test('password reset request shows styled email validation messages', function () {
    $this->withoutMiddleware(PreventRequestForgery::class);

    $this->get('/forgot-password')
        ->assertSuccessful()
        ->assertSee('method="POST" novalidate', false)
        ->assertSee('Email Reset Link');

    $this->followingRedirects()->from('/forgot-password')->post('/forgot-password', [
        'email' => 'bad-email',
    ])->assertSuccessful()
        ->assertSee('The email field must be a valid email address.', false)
        ->assertSee('field-error', false)
        ->assertSee('is-invalid', false)
        ->assertSee('id="reset-email-error"', false);
});

test('password reset sends a link and changes the password only after token verification', function () {
    $this->withoutMiddleware(PreventRequestForgery::class);
    Notification::fake();
    $oldPassword = 'Old#Pass123';
    $newPassword = 'New#Pass123';
    $user = User::factory()->create(['password' => Hash::make($oldPassword)]);

    $this->post(route('password.email'), ['email' => $user->email])
        ->assertRedirect()
        ->assertSessionHas('status');

    expect(Hash::check($oldPassword, $user->fresh()->password))->toBeTrue();

    $token = null;
    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user, &$token) {
        $token = $notification->token;

        return $token !== null
            && str_contains(
                $notification->toMail($user)->actionUrl,
                route('password.reset', ['token' => $token, 'email' => $user->email], false),
            );
    });

    $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
        ->assertSuccessful()
        ->assertSee('Choose a New Password')
        ->assertSee('name="token"', false);

    $this->post(route('password.update'), [
        'email' => $user->email,
        'token' => $token,
        'password' => $newPassword,
        'password_confirmation' => $newPassword,
    ])->assertRedirect(route('login'));

    expect(Hash::check($newPassword, $user->fresh()->password))->toBeTrue();
    $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
});

test('password reset rejects invalid tokens without changing the password', function () {
    $this->withoutMiddleware(PreventRequestForgery::class);
    Notification::fake();
    $oldPassword = 'Old#Pass123';
    $user = User::factory()->create(['password' => Hash::make($oldPassword)]);

    $this->post(route('password.email'), ['email' => $user->email]);
    $this->post(route('password.update'), [
        'email' => $user->email,
        'token' => 'invalid-token',
        'password' => 'New#Pass123',
        'password_confirmation' => 'New#Pass123',
    ])->assertSessionHasErrors('email');

    expect(Hash::check($oldPassword, $user->fresh()->password))->toBeTrue();
});

test('password reset requests do not reveal whether an email is registered', function () {
    $this->withoutMiddleware(PreventRequestForgery::class);
    Notification::fake();

    $this->post(route('password.email'), ['email' => 'missing@example.com'])
        ->assertRedirect()
        ->assertSessionHas('status');

    Notification::assertNothingSent();
});

test('password reset email transport failures return a helpful message instead of a server error', function () {
    $this->withoutMiddleware(PreventRequestForgery::class);
    Password::shouldReceive('sendResetLink')
        ->once()
        ->with(['email' => 'test@example.com'])
        ->andThrow(new TransportException('SMTP authentication failed.'));
    Log::shouldReceive('error')
        ->once()
        ->with('Password reset email delivery failed.', \Mockery::on(
            fn (array $context): bool => $context['exception'] instanceof TransportException,
        ));

    $this->from('/forgot-password')->post(route('password.email'), [
        'email' => 'test@example.com',
    ])->assertRedirect('/forgot-password')
        ->assertSessionHasErrors([
            'email' => 'We could not send the password reset email right now. Please try again later.',
        ]);
});

test('registration rejects passwords outside the password policy', function (string $password) {
    $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => $password,
        'terms' => '1',
    ])->assertSessionHasErrors('password');

    $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
})->with([
    'short password' => 'Ab#1234',
    'long password' => 'Ab#12345678901234',
    'missing number' => 'Valid#Password',
    'missing special character' => 'ValidPassword123',
]);

test('profile rejects names shorter than two characters or containing numbers', function (string $name) {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('profile.update'), [
        'name' => $name,
        'email' => $user->email,
    ])->assertSessionHasErrors('name');

    expect($user->fresh()->name)->not->toBe($name);
})->with([
    'one character' => 'J',
    'contains numbers' => 'Gamer7',
]);

test('profile accepts the current email but rejects an email used by another account', function () {
    $user = User::factory()->create();
    $anotherUser = User::factory()->create();

    $this->actingAs($user)->post(route('profile.update'), [
        'name' => 'Updated Name',
        'email' => $user->email,
    ])->assertSessionHasNoErrors();

    $this->post(route('profile.update'), [
        'name' => 'Updated Name',
        'email' => $anotherUser->email,
    ])->assertSessionHasErrors('email');
});

test('registration requires acceptance of the terms', function () {
    $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'Aa#12345',
    ])->assertSessionHasErrors('terms');
});

test('login rejects passwords outside the password policy', function (string $password) {
    $this->post('/login', [
        'email' => 'test@example.com',
        'password' => $password,
    ])->assertSessionHasErrors('password');
})->with([
    'short password' => 'Ab#1234',
    'long password' => 'Ab#12345678901234',
    'missing number' => 'Valid#Password',
    'missing special character' => 'ValidPassword123',
]);

test('a user can log in with a password that meets the password policy', function () {
    $password = 'Valid#Pass123';
    $user = User::factory()->create([
        'password' => Hash::make($password),
    ]);

    $this->post('/login', [
        'email' => $user->email,
        'password' => $password,
    ])->assertRedirect(route('home'));

    $this->assertAuthenticatedAs($user);
});
