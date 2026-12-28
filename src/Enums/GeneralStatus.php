<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum GeneralStatus: string
{
    case DELIVERED = 'DELIVERED';
    case EXPIRED = 'EXPIRED';
    case PENDING = 'PENDING';
    case REJECTED = 'REJECTED';
    case UNDELIVERABLE = 'UNDELIVERABLE';
}
