<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum Event10: string
{
    case DELIVERY = 'DELIVERY';
    case SEEN = 'SEEN';
    case SENT = 'SENT';
}
