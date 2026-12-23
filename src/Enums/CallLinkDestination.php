<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CallLinkDestination: string
{
    case PHONE = 'PHONE';
    case ROOM = 'ROOM';
    case WEBRTC = 'WEBRTC';
}
