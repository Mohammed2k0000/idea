<?php

namespace App\Actions;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CreateIdea
{
    public function execute(array $attributes, User $user)
    {
        /** @var User $user */
        $user ??= Auth::user();
        $data = collect($attributes)->only(['title', 'description', 'status', 'links'])->toArray();

        if ($attributes['image'] ?? false) {
            $data['image_path'] = $attributes['image']->store('ideas-images', 'public');
        }
        DB::transaction(function () use ($data, $attributes, $user) {
            $idea = $user->ideas()->create($data);

            $steps = collect($attributes['steps'] ?? [])->map(fn($step) => ['description' => $step]);
            $idea->steps()->createMany($steps);
        });
    }
}
