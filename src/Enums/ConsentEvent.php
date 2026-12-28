<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ConsentEvent: string
{
    case SUBSCRIBE = 'SUBSCRIBE';
    case UNSUBSCRIBE = 'UNSUBSCRIBE';
}
