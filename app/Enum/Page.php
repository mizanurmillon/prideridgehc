<?php

namespace App\Enum;

enum Page : string
{
    case HOME = 'home';
    case ABOUT_US = 'about_us';
    case SERVICE = 'service';
    case TEAM = 'team';

    case SHARE = 'share';
}
