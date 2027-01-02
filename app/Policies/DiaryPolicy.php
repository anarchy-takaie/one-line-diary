<?php

namespace App\Policies;

use App\Models\Diary;
use App\Models\User;

class DiaryPolicy
{
    /**
     * 日記を編集できるか判定
     */
    public function update(User $user, Diary $diary): bool
    {
        // 投稿した本人のみ許可する
        return $user->id === $diary->user_id;
    }
}
