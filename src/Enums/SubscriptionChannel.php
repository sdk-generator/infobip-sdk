<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum SubscriptionChannel: string
{
    case AGENTOS = 'AGENT_OS';
    case APPLEMESSAGESFORBUSINESS = 'APPLE_MESSAGES_FOR_BUSINESS';
    case BLOCKLIST = 'BLOCKLIST';
    case CUSTOMERENGAGEMENT = 'CUSTOMER_ENGAGEMENT';
    case EMAIL = 'EMAIL';
    case FACEBOOK = 'FACEBOOK';
    case INSTAGRAM = 'INSTAGRAM';
    case KAKAOALIM = 'KAKAO_ALIM';
    case KAKAOBRANDMESSAGE = 'KAKAO_BRAND_MESSAGE';
    case LINE = 'LINE';
    case MMS = 'MMS';
    case MOBILEIDENTITY = 'MOBILE_IDENTITY';
    case MOBILEPUSH = 'MOBILE_PUSH';
    case NUMBERLOOKUP = 'NUMBER_LOOKUP';
    case OPENCHANNEL = 'OPEN_CHANNEL';
    case RCS = 'RCS';
    case REGISTRATION = 'REGISTRATION';
    case SMS = 'SMS';
    case VIBER = 'VIBER';
    case VOICEVIDEO = 'VOICE_VIDEO';
    case WEBPUSH = 'WEB_PUSH';
    case WHATSAPP = 'WHATSAPP';
    case ZALO = 'ZALO';
}
