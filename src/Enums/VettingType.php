<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum VettingType: string
{
    case ENHANCED = 'ENHANCED';
    case POLITICAL = 'POLITICAL';
    case STANDARD = 'STANDARD';
}
