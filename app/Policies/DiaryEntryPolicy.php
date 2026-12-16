<?php

namespace App\Policies;

use App\Models\DiaryEntry;
use App\Models\User;

class DiaryEntryPolicy
{
    public function view(User $user, DiaryEntry $diaryEntry): bool
    {
        return (string) $diaryEntry->child->user_id === (string) $user->id;
    }

    public function update(User $user, DiaryEntry $diaryEntry): bool
    {
        return (string) $diaryEntry->child->user_id === (string) $user->id;
    }

    public function delete(User $user, DiaryEntry $diaryEntry): bool
    {
        return (string) $diaryEntry->child->user_id === (string) $user->id;
    }
}
