<?php

use App\Models\Jiri;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

it('allows a user to view his own jiri', function () {
    // Arrange
    $user = User::factory()->create();

    $jiri = Jiri::factory()->create([
        'user_id' => $user->id,
        'name' => 'Design Web',
        'slug' => 'design-web',
    ]);

    actingAs($user);

    // Act
    $response = get(route('epreuves.show', $jiri));

    // Assert
    $response->assertStatus(200);
    $response->assertSee($jiri->name);
}
);

it('prevents a user from viewing a jiri belonging to another user', function () {
    // Arrange
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    $jiri = Jiri::factory()->create([
        'user_id' => $user2->id,
        'name' => 'Projet Web',
        'slug' => 'projet-web',
    ]);

    actingAs($user1);

    // Act
    $response = get(route('epreuves.show', $jiri));

    // Assert
    $response->assertStatus(404);
}
);

it('returns a 404 when a jiri does not exist', function () {
    // Arrange
    $user = User::factory()->create();
    actingAs($user);

    // Act
    $response = get(route('epreuves.show', 'unknown-jiri'));

    // Assert
    $response->assertStatus(404);
}
);
