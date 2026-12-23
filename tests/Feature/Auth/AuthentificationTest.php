<?php

use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertAuthenticatedAs;
use function Pest\Laravel\assertGuest;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

it('displays the home page', function () {
    // Act
    $response = get(route('home'));

    // Assert
    $response->assertStatus(200);
}
);

it('displays the login page', function () {
    // Act
    $response = get(route('login'));

    // Assert
    $response->assertStatus(200);
}
);

it('allows a user to log in', function () {
    // Arrange
    $user = User::factory()->create();

    // Act
    $response = post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    // Assert
    assertAuthenticatedAs($user);
    $response->assertRedirect(route('epreuves'));
}
);

it('allows a user to log out', function () {
    // Arrange
    $user = User::factory()->create();

    actingAs($user);

    // Act
    $response = post(route('logout'));

    // Assert
    assertGuest();
    $response->assertStatus(302);
}
);

it('requires an email and a password', function () {
    // Arrange
    $credentials = [
        'email' => '',
        'password' => '',
    ];

    // Act
    $response = post(route('login'), $credentials);

    // Assert
    $response->assertSessionHasErrors(['email', 'password']);
    assertGuest();
}
);

it('prevents a user from logging in with an incorrect password', function () {
    // Arrange
    $user = User::factory()->create();

    // Act
    $response = post(route('login'), [
        'email' => $user->email,
        'password' => 'incorrect-password',
    ]);

    // Assert
    $response->assertSessionHasErrors('email');
    assertGuest();
}
);
