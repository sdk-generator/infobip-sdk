<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum VoiceClientType: string
{
    case LIVECHAT = 'LIVE_CHAT';
    case PSTN = 'PSTN';
    case VIBER = 'VIBER';
    case WEBRTC = 'WEBRTC';
    case WHATSAPP = 'WHATSAPP';
}
