<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum PersonDeletedPayloadPersonType: string
{
    case AGENT = 'AGENT';
    case CUSTOMER = 'CUSTOMER';
    case LEAD = 'LEAD';
}
