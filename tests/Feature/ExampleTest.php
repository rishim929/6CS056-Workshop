<?php

test('the application redirects to the students page', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('students.index'));
});