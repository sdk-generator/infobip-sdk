<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\MessagesApi\Resource1\Messages\Post;

enum Channel: string
{
    case APPLEMB = 'APPLE_MB';
    case INSTAGRAMDM = 'INSTAGRAM_DM';
    case KAKAOALIM = 'KAKAO_ALIM';
    case LINEON = 'LINE_ON';
    case MESSENGER = 'MESSENGER';
    case MMS = 'MMS';
    case RCS = 'RCS';
    case SMS = 'SMS';
    case VIBERBM = 'VIBER_BM';
    case VIBERBOT = 'VIBER_BOT';
    case WHATSAPP = 'WHATSAPP';
}
