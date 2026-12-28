<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum InvokerInfoType: string
{
    case Client = 'client';
    case System = 'system';
    case User = 'user';
}
