<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ExecutionMode: string
{
    case ASYNC = 'ASYNC';
    case SYNC = 'SYNC';
}
