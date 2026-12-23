<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CallResponseType: string
{
    case ACCEPT = 'ACCEPT';
    case REJECT = 'REJECT';
}
