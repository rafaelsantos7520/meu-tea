<?php

namespace App\Policies;

use App\Models\DiaryEntry;
use App\Models\User;

class DiaryEntryPolicy
{
    public function view(User $user, DiaryEntry $diaryEntry): bool
    {
        return $diaryEntry->child->user_id === $user->id;
    }

    public function update(User $user, DiaryEntry $diaryEntry): bool
    {
        return $diaryEntry->child->user_id === $user->id;
    }

    public function delete(User $user, DiaryEntry $diaryEntry): bool
    {
        return $diaryEntry->child->user_id === $user->id;
    }
}
