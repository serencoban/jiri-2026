<?php

use App\Models\Jiri;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

it('redirects guests to the login page', function () {
    // Act
    $response = get(route('epreuves'));

    // Assert
    $response->assertRedirect(route('login'));
}
);

it('allows an authenticated user to access the jiris page', function () {
    // Arrange
    $user = User::factory()->create();

    actingAs($user);

    // Act
    $response = get(route('epreuves'));

    // Assert
    $response->assertStatus(200);
}
);

it('displays only the jiris belonging to the authenticated user', function () {
    // Arrange
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    $jiri1 = Jiri::factory()->create([
        'user_id' => $user1->id,
        'name' => 'Design Web',
        'slug' => 'design-web',
    ]);

    $jiri2 = Jiri::factory()->create([
        'user_id' => $user2->id,
        'name' => 'Projet Web',
        'slug' => 'projet-web',
    ]);

    actingAs($user1);

    // Act
    $response = get(route('epreuves'));

    // Assert
    $response->assertStatus(200);
    $response->assertSee($jiri1->name);
    $response->assertDontSee($jiri2->name);
}
);

it(
    'tells the user that there are no jiris if he has none',
    function () {
        // Arrange
        $user = User::factory()->create();

        actingAs($user);

        // Act
        $response = get(route('epreuves'));

        // Assert
        $response->assertSee(__('unavailable.jiri_notfound'));
    }
);
