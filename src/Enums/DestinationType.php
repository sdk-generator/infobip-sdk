<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum DestinationType: string
{
    case APPLICATION = 'APPLICATION';
    case CONVERSATIONS = 'CONVERSATIONS';
    case PHONE = 'PHONE';
    case ROOM = 'ROOM';
    case VIBER = 'VIBER';
    case WEBRTC = 'WEBRTC';
}
