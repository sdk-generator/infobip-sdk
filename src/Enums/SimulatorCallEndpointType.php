<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum SimulatorCallEndpointType: string
{
    case PHONE = 'PHONE';
    case SIP = 'SIP';
    case WEBRTC = 'WEBRTC';
    case WHATSAPP = 'WHATSAPP';
}
