<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ViberBotMediaScaleType: string
{
    case CROP = 'CROP';
    case FILL = 'FILL';
    case FIT = 'FIT';
}
