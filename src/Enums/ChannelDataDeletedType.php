<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ChannelDataDeletedType: string
{
    case APPLEBC = 'APPLE_BC';
    case EMAIL = 'EMAIL';
    case FACEBOOK = 'FACEBOOK';
    case INSTAGRAM = 'INSTAGRAM';
    case INSTAGRAMDM = 'INSTAGRAM_DM';
    case KAKAOSANGDAM = 'KAKAO_SANGDAM';
    case LINE = 'LINE';
    case LIVECHAT = 'LIVE_CHAT';
    case MSISDN = 'MSISDN';
    case OPENCHANNEL = 'OPEN_CHANNEL';
    case PUSH = 'PUSH';
    case TELEGRAM = 'TELEGRAM';
    case TWITTER = 'TWITTER';
    case VIBERBOTS = 'VIBER_BOTS';
    case WEBPUSH = 'WEB_PUSH';
}
