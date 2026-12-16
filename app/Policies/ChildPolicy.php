<?php

namespace App\Policies;

use App\Models\Child;
use App\Models\User;

class ChildPolicy
{
    public function view(User $user, Child $child): bool
    {
        return (string) $child->user_id === (string) $user->id;
    }

    public function update(User $user, Child $child): bool
    {
        return (string) $child->user_id === (string) $user->id;
    }

    public function delete(User $user, Child $child): bool
    {
        return (string) $child->user_id === (string) $user->id;
    }
}
