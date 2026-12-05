<?php

namespace App\Enums;

enum MenuType: string
{
    /** À la carte: every product has its own price. */
    case Card = 'card';

    /** Set menu: a single price for the whole menu. */
    case SetMenu = 'set_menu';

    /** An uploaded PDF document instead of sections and products. */
    case Pdf = 'pdf';
}
