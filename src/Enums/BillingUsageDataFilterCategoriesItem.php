<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum BillingUsageDataFilterCategoriesItem: string
{
    case AGENTOS = 'AGENTOS';
    case AI = 'AI';
    case APPLEMB = 'APPLE_MB';
    case CARRIERLOOKUP = 'CARRIER_LOOKUP';
    case EMAIL = 'EMAIL';
    case EMAILVALIDATION = 'EMAIL_VALIDATION';
    case KAKAO = 'KAKAO';
    case LIVECHAT = 'LIVE_CHAT';
    case MMS = 'MMS';
    case MMSOPERATORFEE = 'MMS_OPERATOR_FEE';
    case MOBILEPUSH = 'MOBILE_PUSH';
    case NUMBERLOOKUP = 'NUMBER_LOOKUP';
    case OPENCHANNEL = 'OPEN_CHANNEL';
    case RCS = 'RCS';
    case RCSOPERATORFEE = 'RCS_OPERATOR_FEE';
    case SMS = 'SMS';
    case SMSOPERATORFEE = 'SMS_OPERATOR_FEE';
    case VIBER = 'VIBER';
    case VOICEVIDEO = 'VOICE_VIDEO';
    case WHATSAPP = 'WHATSAPP';
}
