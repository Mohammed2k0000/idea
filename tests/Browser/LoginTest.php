<?php
use App\Models\User;
test('Login a registered user', function () {

    User::factory()->create([
        'name'     => 'John Doe',
        'email'    => 'john@example.com',
        'password' => bcrypt('password'),
    ]);

visit('/login')
->fill('email','john@example.com')
->fill('password','password')
->press('Login')
->assertPathIs('/');

});
