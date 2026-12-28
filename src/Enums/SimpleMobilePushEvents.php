<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum SimpleMobilePushEvents: string
{
    case DELIVERY = 'DELIVERY';
    case SEEN = 'SEEN';
    case SENT = 'SENT';
}
