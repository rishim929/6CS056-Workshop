<?php

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('courses page displays successfully', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->get(route('courses.index'));

    $response->assertStatus(200);
});

test('course can be created', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->post(route('courses.store'), [
            'name' => 'Test Course',
            'description' => 'Testing course creation',
            'duration' => 12,
            'fee' => 15000,
            'difficulty' => 'Medium',
            'is_active' => 1,
        ]);

    $response->assertRedirect(route('courses.index'));

    $this->assertDatabaseHas('courses', [
        'name' => 'Test Course',
        'user_id' => $user->id,
    ]);
});

test('course details can be viewed', function () {
    $user = User::factory()->create();
    $course = Course::factory()->for($user)->create();

    $response = $this->actingAs($user)
        ->get(route('courses.show', $course));

    $response->assertStatus(200);
});

test('course can be updated', function () {
    $user = User::factory()->create();
    $course = Course::factory()->for($user)->create();

    $response = $this->actingAs($user)
        ->put(route('courses.update', $course), [
            'name' => 'Updated Course',
            'description' => 'Updated description',
            'duration' => 16,
            'fee' => 20000,
            'difficulty' => 'Hard',
            'is_active' => 1,
        ]);

    $response->assertRedirect(route('courses.show', $course));

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Updated Course',
    ]);
});

test('course can be deleted', function () {
    $user = User::factory()->create();
    $course = Course::factory()->for($user)->create();

    $response = $this->actingAs($user)
        ->delete(route('courses.destroy', $course));

    $response->assertRedirect(route('courses.index'));

    $this->assertDatabaseMissing('courses', [
        'id' => $course->id,
    ]);
});