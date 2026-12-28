<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum PolicyType: string
{
    case M2M = 'M2M';
    case REDUCED = 'REDUCED';
    case STANDARD = 'STANDARD';
}
