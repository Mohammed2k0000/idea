<?php
use App\Models\Idea;
use App\Models\Step;
test('It belongs to an Idea', function () {

$step = Step::factory()->create();
expect($step->idea)->toBeInstanceOf(Idea::class);
});
