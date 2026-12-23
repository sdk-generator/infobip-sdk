<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum BrandAppealStatus: string
{
    case COMPLETED = 'COMPLETED';
    case PENDING = 'PENDING';
    case REJECTED = 'REJECTED';
}
