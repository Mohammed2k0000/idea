<?php

test('Idea Creation', function () {
     visit('/login')
            ->fill('email', 'karam_mohammedalsajad@gmail.com')
            ->fill('password', '123456@KK')
            ->press('Login')
            ->assertPathIs('/')
            ->visit('/')
            ->click('@create-idea-button')
            ->debug();

});
