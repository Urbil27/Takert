<?php

namespace App\Policies;

use App\Models\Section;
use App\Models\User;

class SectionPolicy
{
    public function manage(User $user, Section $section): bool
    {
        return (new MenuPolicy)->manage($user, $section->menu);
    }
}
