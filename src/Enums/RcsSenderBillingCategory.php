<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RcsSenderBillingCategory: string
{
    case CONVERSATIONAL = 'CONVERSATIONAL';
    case NONCONVERSATIONAL = 'NON_CONVERSATIONAL';
}
