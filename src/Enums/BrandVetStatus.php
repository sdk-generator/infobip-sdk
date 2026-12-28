<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum BrandVetStatus: string
{
    case FAILURE = 'FAILURE';
    case PENDING = 'PENDING';
    case SUCCESS = 'SUCCESS';
}
