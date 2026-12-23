<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum NumberPoolAvailability: string
{
    case AVAILABLE = 'AVAILABLE';
    case INUSE = 'IN_USE';
}
