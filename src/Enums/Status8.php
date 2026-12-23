<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum Status8: string
{
    case ACTIVE = 'ACTIVE';
    case CANCELED = 'CANCELED';
    case CREATED = 'CREATED';
    case EXPIRED = 'EXPIRED';
    case SUCCESS = 'SUCCESS';
}
