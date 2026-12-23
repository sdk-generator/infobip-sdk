<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CallbackEndpointType: string
{
    case PHONE = 'PHONE';
    case SIP = 'SIP';
    case VIBER = 'VIBER';
    case WEBRTC = 'WEBRTC';
    case WEBSOCKET = 'WEBSOCKET';
    case WHATSAPP = 'WHATSAPP';
}
