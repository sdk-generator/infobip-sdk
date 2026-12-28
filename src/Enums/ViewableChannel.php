<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ViewableChannel: string
{
    case APPLEMB = 'APPLE_MB';
    case EMAIL = 'EMAIL';
    case MMS = 'MMS';
    case NEWPUSHNOTIF = 'NEW_PUSH_NOTIF';
    case RCS = 'RCS';
    case SMS = 'SMS';
    case VIBER = 'VIBER';
    case VOICEOUTBOUNDTTS = 'VOICE_OUTBOUND_TTS';
    case WHATSAPP = 'WHATSAPP';
}
