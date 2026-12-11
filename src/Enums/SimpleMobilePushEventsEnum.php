<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - 6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f.SimpleMobilePushEvents
 */
enum SimpleMobilePushEventsEnum: string
{
    case DELIVERY = 'DELIVERY';
    case SEEN = 'SEEN';
    case SENT = 'SENT';
}
