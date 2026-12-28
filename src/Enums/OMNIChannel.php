<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum OMNIChannel: string
{
    case EMAIL = 'EMAIL';
    case FACEBOOK = 'FACEBOOK';
    case KAKAOALIM = 'KAKAO_ALIM';
    case KAKAOCHINGU = 'KAKAO_CHINGU';
    case LINE = 'LINE';
    case MMS = 'MMS';
    case PARSECO = 'PARSECO';
    case PUSH = 'PUSH';
    case SMS = 'SMS';
    case VIBER = 'VIBER';
    case VKONTAKTE = 'VKONTAKTE';
    case VOICE = 'VOICE';
    case WHATSAPP = 'WHATSAPP';
}
