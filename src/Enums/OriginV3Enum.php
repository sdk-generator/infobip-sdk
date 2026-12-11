<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Source system that last modified this person record.
 *
 * Used by:
 * - 41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2.OriginV3
 * - d76a8e2b7d80b5cb0751e11a31b96eabeaf6b2ec1de2932507f7f2749e61e91c.OriginV3
 */
enum OriginV3Enum: string
{
    case AMS = 'AMS';
    case ANSWERS = 'ANSWERS';
    case API = 'API';
    case COMPUTED = 'COMPUTED';
    case CONVERSATIONS = 'CONVERSATIONS';
    case DYNAMICS = 'DYNAMICS';
    case FACEBOOK = 'FACEBOOK';
    case FLOW = 'FLOW';
    case FORMS = 'FORMS';
    case IMPORT = 'IMPORT';
    case INSTAGRAMDM = 'INSTAGRAM_DM';
    case INTEGRATION = 'INTEGRATION';
    case KAKAOTALK = 'KAKAO_TALK';
    case LINE = 'LINE';
    case LIVECHAT = 'LIVE_CHAT';
    case PORTAL = 'PORTAL';
    case PUSH = 'PUSH';
    case SALESFORCE = 'SALESFORCE';
    case TELEGRAM = 'TELEGRAM';
    case TIKTOKBM = 'TIKTOK_BM';
    case UNKNOWN = 'UNKNOWN';
    case VKONTAKTE = 'VKONTAKTE';
    case WEBSDK = 'WEB_SDK';
    case WHATSAPP = 'WHATSAPP';
    case ZALOFOLLOWER = 'ZALO_FOLLOWER';
    case ZAPIER = 'ZAPIER';
}
