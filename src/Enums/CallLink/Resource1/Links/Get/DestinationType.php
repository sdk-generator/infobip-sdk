<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\CallLink\Resource1\Links\Get;

enum DestinationType: string
{
    case APPLICATION = 'APPLICATION';
    case CONVERSATIONS = 'CONVERSATIONS';
    case PHONE = 'PHONE';
    case ROOM = 'ROOM';
    case VIBER = 'VIBER';
    case WEBRTC = 'WEBRTC';
}
