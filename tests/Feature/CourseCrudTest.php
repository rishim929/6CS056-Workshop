<?php

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('courses page displays successfully', function () {
    $response = $this->get(route('courses.index'));

    $response->assertStatus(200);
});

test('course can be created', function () {
    $response = $this->post(route('courses.store'), [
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
    ]);
});

test('course details can be viewed', function () {
    $course = Course::factory()->create();

    $response = $this->get(route('courses.show', $course));

    $response->assertStatus(200);
});

test('course can be updated', function () {
    $course = Course::factory()->create();

    $response = $this->put(route('courses.update', $course), [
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
    $course = Course::factory()->create();

    $response = $this->delete(route('courses.destroy', $course));

    $response->assertRedirect(route('courses.index'));

    $this->assertDatabaseMissing('courses', [
        'id' => $course->id,
    ]);
});