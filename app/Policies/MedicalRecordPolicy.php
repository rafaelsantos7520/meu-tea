<?php

namespace App\Policies;

use App\Models\MedicalRecord;
use App\Models\User;

class MedicalRecordPolicy
{
    public function view(User $user, MedicalRecord $medicalRecord): bool
    {
        return (string) $medicalRecord->child->user_id === (string) $user->id;
    }

    public function delete(User $user, MedicalRecord $medicalRecord): bool
    {
        return (string) $medicalRecord->child->user_id === (string) $user->id;
    }
}
