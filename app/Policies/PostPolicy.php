<?php

namespace App\Policies;

use App\Models\{Post, User};

class PostPolicy
{
    public function update(User $user, Post $model): bool { return $user->id === $model->user_id; }
    public function delete(User $user, Post $model): bool { return $user->id === $model->user_id; }
}
