<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum EndpointType: string
{
    case PHONE = 'PHONE';
    case WEBRTC = 'WEBRTC';
}
