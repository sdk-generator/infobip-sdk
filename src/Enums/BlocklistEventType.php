<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum BlocklistEventType: string
{
    case BLOCK = 'BLOCK';
    case UNBLOCK = 'UNBLOCK';
}
