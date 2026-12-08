<?php

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('students page displays successfully', function () {
    $response = $this->get(route('students.index'));

    $response->assertStatus(200);
});

test('student can be created', function () {
    $response = $this->post(route('students.store'), [
        'name' => 'Test Student',
        'email' => 'teststudent@example.com',
        'phone' => '9800000000',
        'address' => 'Biratnagar',
        'date_of_birth' => '2005-05-15',
    ]);

    $response->assertRedirect(route('students.index'));

    $this->assertDatabaseHas('students', [
        'email' => 'teststudent@example.com',
    ]);
});

test('student details can be viewed', function () {
    $student = Student::factory()->create();

    $response = $this->get(route('students.show', $student));

    $response->assertStatus(200);
});

test('student can be updated', function () {
    $student = Student::factory()->create();

    $response = $this->put(route('students.update', $student), [
        'name' => 'Updated Student',
        'email' => 'updated@example.com',
        'phone' => '9811111111',
        'address' => 'Kathmandu',
        'date_of_birth' => '2004-04-10',
    ]);

    $response->assertRedirect(route('students.show', $student));

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Updated Student',
    ]);
});

test('student can be deleted', function () {
    $student = Student::factory()->create();

    $response = $this->delete(route('students.destroy', $student));

    $response->assertRedirect(route('students.index'));

    $this->assertDatabaseMissing('students', [
        'id' => $student->id,
    ]);
});