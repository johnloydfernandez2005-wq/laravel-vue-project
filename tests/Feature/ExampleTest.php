<?php

test('the home page redirects to the expense tracker', function () {
    $this->get('/')->assertRedirect('/expenses');
});

test('the expense tracker page loads', function () {
    $this->get('/expenses')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('ExpenseTracker'));
});
