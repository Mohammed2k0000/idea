<?php

test('Register a new user', function () {

visit('/register')
->fill('name','Toni Doe')
->fill('email','Toni@example.com')
->fill('password','password')
->click('Create Account')
->assertPathIs('/')
->assertSee('Welcome, Toni Doe');

});
