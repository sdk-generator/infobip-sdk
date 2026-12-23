<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ApplePayLineItemType: string
{
    case FinalModel = 'final';
    case Pending = 'pending';
}
