<?php
use App\Models\Idea;
use App\Models\User;
use App\Models\Step;
test('Idea belongs to a user', function () {

$idea = Idea::factory()->create();
expect($idea->user)->toBeInstanceOf(User::class);

});

test('Idea has many steps', function () {
    $idea = Idea::factory()->create();

    $steps = Step::factory()->create([
        'idea_id' => $idea->id
    ]);

    expect($idea->steps)->toHaveCount(1);
});
