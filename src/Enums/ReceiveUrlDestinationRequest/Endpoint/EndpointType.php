<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\ReceiveUrlDestinationRequest\Endpoint;

enum EndpointType: string
{
    case PHONE = 'PHONE';
    case SIP = 'SIP';
    case VIBER = 'VIBER';
    case WEBRTC = 'WEBRTC';
    case WEBSOCKET = 'WEBSOCKET';
}
