<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum WebhookPersonUniqueFieldType: string
{
    case APPLEBUSINESSCHAT = 'APPLE_BUSINESS_CHAT';
    case EMAIL = 'EMAIL';
    case EXTERNALID = 'EXTERNAL_ID';
    case FACEBOOK = 'FACEBOOK';
    case LINE = 'LINE';
    case PHONE = 'PHONE';
    case WHATSAPP = 'WHATSAPP';
}
