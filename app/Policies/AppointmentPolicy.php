<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    public function view(User $user, Appointment $appointment): bool
    {
        return (string) $appointment->child->user_id === (string) $user->id;
    }

    public function update(User $user, Appointment $appointment): bool
    {
        return (string) $appointment->child->user_id === (string) $user->id;
    }

    public function delete(User $user, Appointment $appointment): bool
    {
        return (string) $appointment->child->user_id === (string) $user->id;
    }
}
