<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum BusinessIdentifierType: string
{
    case DUNS = 'DUNS';
    case GIIN = 'GIIN';
    case LEI = 'LEI';
}
