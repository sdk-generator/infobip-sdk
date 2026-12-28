<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum NumberPresentationFormat: string
{
    case E164 = 'E164';
    case INTERNATIONAL = 'INTERNATIONAL';
    case USNATIONAL = 'US_NATIONAL';
}
