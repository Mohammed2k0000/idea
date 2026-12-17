<?php

namespace App\Policies;

use App\Models\User;
use App\Models\idea;
use Illuminate\Auth\Access\Response;

class IdeaPolicy
{

    public function workWith(User $user, idea $idea): bool
    {
        return $idea->user->is($user);
    }


}
