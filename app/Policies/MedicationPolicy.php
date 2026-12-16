<?php

namespace App\Policies;

use App\Models\Medication;
use App\Models\User;

class MedicationPolicy
{
    public function view(User $user, Medication $medication): bool
    {
        return (string) $medication->child->user_id === (string) $user->id;
    }

    public function update(User $user, Medication $medication): bool
    {
        return (string) $medication->child->user_id === (string) $user->id;
    }

    public function delete(User $user, Medication $medication): bool
    {
        return (string) $medication->child->user_id === (string) $user->id;
    }
}
