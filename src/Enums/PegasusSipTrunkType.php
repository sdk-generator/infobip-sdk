<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum PegasusSipTrunkType: string
{
    case AUTHENTICATED = 'AUTHENTICATED';
    case PROVIDER = 'PROVIDER';
    case REGISTERED = 'REGISTERED';
    case STATICModel = 'STATIC';
}
