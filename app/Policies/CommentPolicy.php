<?php

namespace App\Policies;

use App\Models\{Comment, User};

class CommentPolicy
{
    public function delete(User $user, Comment $model): bool { return $user->id === $model->user_id; }
}
