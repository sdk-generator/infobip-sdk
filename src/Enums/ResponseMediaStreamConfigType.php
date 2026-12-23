<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ResponseMediaStreamConfigType: string
{
    case MEDIASTREAMING = 'MEDIA_STREAMING';
    case WEBSOCKETENDPOINT = 'WEBSOCKET_ENDPOINT';
}
