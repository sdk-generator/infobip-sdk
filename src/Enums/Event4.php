<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum Event4: string
{
    case ARTIFICIALCLICK = 'ARTIFICIAL_CLICK';
    case CLICK = 'CLICK';
    case COMPLAINT = 'COMPLAINT';
    case DELIVERY = 'DELIVERY';
    case HIGHBOUNCERATEBLOCKED = 'HIGH_BOUNCE_RATE_BLOCKED';
    case HIGHBOUNCERATEWARNING = 'HIGH_BOUNCE_RATE_WARNING';
    case LATEBOUNCE = 'LATE_BOUNCE';
    case OPEN = 'OPEN';
    case UNSUBSCRIBE = 'UNSUBSCRIBE';
}
