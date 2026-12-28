<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RcsMoTrafficType: string
{
    case BASIC = 'BASIC';
    case RICH = 'RICH';
    case RICHMEDIA = 'RICH_MEDIA';
    case SINGLE = 'SINGLE';
}
