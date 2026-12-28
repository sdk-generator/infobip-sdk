<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Callrouting\Resource1\Routes\Get;

enum EndpointType: string
{
    case PHONE = 'PHONE';
    case SIP = 'SIP';
    case VIBER = 'VIBER';
    case WEBRTC = 'WEBRTC';
    case WEBSOCKET = 'WEBSOCKET';
}
