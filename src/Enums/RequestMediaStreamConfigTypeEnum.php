<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Media stream configuration type.
 *
 * Used by:
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.RequestMediaStreamConfigType
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.ResponseMediaStreamConfigType
 */
enum RequestMediaStreamConfigTypeEnum: string
{
    case MEDIASTREAMING = 'MEDIA_STREAMING';
    case WEBSOCKETENDPOINT = 'WEBSOCKET_ENDPOINT';
}
