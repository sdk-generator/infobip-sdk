<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\People\Resource3\Events\Post;

enum PersonUniqueFieldType: string
{
    case APPLEBUSINESSCHAT = 'APPLE_BUSINESS_CHAT';
    case EMAIL = 'EMAIL';
    case EXTERNALID = 'EXTERNAL_ID';
    case FACEBOOK = 'FACEBOOK';
    case GOOGLEBUSINESSMESSAGES = 'GOOGLE_BUSINESS_MESSAGES';
    case ID = 'ID';
    case INSTAGRAM = 'INSTAGRAM';
    case INSTAGRAMDM = 'INSTAGRAM_DM';
    case KAKAOSANGDAM = 'KAKAO_SANGDAM';
    case LINE = 'LINE';
    case LIVECHAT = 'LIVE_CHAT';
    case PHONE = 'PHONE';
    case PUSH = 'PUSH';
    case TELEGRAM = 'TELEGRAM';
    case TIKTOKBM = 'TIKTOK_BM';
    case TWITTER = 'TWITTER';
    case VIBERBOTS = 'VIBER_BOTS';
    case WEBPUSH = 'WEB_PUSH';
    case WHATSAPP = 'WHATSAPP';
    case ZALOFOLLOWER = 'ZALO_FOLLOWER';
}
