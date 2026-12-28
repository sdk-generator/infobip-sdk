<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Omni\Resource1\Logs\Get;

enum OmniChannel: string
{
    case EMAIL = 'EMAIL';
    case KAKAOALIM = 'KAKAO_ALIM';
    case KAKAOCHINGU = 'KAKAO_CHINGU';
    case LINE = 'LINE';
    case PUSH = 'PUSH';
    case SMS = 'SMS';
    case VIBER = 'VIBER';
    case VKONTAKTE = 'VKONTAKTE';
    case VOICE = 'VOICE';
    case WHATSAPP = 'WHATSAPP';
}
