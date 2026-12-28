<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Numbers\Resource1\Numbers\Get;

enum NumberType: string
{
    case FACEBOOK = 'FACEBOOK';
    case KAKAOSANGDAM = 'KAKAO_SANGDAM';
    case OPENCHANNEL = 'OPEN_CHANNEL';
    case RCS = 'RCS';
    case SHORTCODE = 'SHORT_CODE';
    case SHORTCODEUSSD = 'SHORT_CODE_USSD';
    case SIMHOSTING = 'SIM_HOSTING';
    case TELEGRAM = 'TELEGRAM';
    case VIBER = 'VIBER';
    case VIBERVOICE = 'VIBER_VOICE';
    case VIRTUALLONGNUMBER = 'VIRTUAL_LONG_NUMBER';
    case VIRTUALLONGNUMBERCALLTRIGGER = 'VIRTUAL_LONG_NUMBER_CALL_TRIGGER';
    case VIRTUALSIMHOSTING = 'VIRTUAL_SIM_HOSTING';
    case WHATSAPP = 'WHATSAPP';
    case ZALOFOLLOWER = 'ZALO_FOLLOWER';
    case ZALOZMS = 'ZALO_ZMS';
}
