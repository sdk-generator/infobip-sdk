<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum SimpleBlocklistEvents: string
{
    case BLOCK = 'BLOCK';
    case UNBLOCK = 'UNBLOCK';
}
