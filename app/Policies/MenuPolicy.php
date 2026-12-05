<?php

namespace App\Policies;

use App\Models\Menu;
use App\Models\User;

class MenuPolicy
{
    /** Edit, publish or delete the menu and everything inside it. */
    public function manage(User $user, Menu $menu): bool
    {
        return $menu->establishment()->where('user_id', $user->id)->exists();
    }
}
