<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Channel;

/**
 * Available communication channels
 *
 * Used by:
 * - e89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2.CreateMessageApiRequest.Channel
 * - Ccaas.Resource1.Conversations.ByConversationId.Messages.Get.Query.Channel
 */
enum ApiRequestEnum: string
{
    case APPLEBUSINESSCHAT = 'APPLE_BUSINESS_CHAT';
    case EMAIL = 'EMAIL';
    case FACEBOOKMESSENGER = 'FACEBOOK_MESSENGER';
    case INSTAGRAMMESSAGING = 'INSTAGRAM_MESSAGING';
    case KAKAOSANGDAM = 'KAKAO_SANGDAM';
    case LINE = 'LINE';
    case LIVECHAT = 'LIVE_CHAT';
    case RCS = 'RCS';
    case SMS = 'SMS';
    case TELEGRAM = 'TELEGRAM';
    case VIBER = 'VIBER';
    case VIBERBOT = 'VIBER_BOT';
    case WHATSAPP = 'WHATSAPP';
}
