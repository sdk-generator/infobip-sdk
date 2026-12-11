<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Type of unique ID
 *
 * Used by:
 * - 900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0.WebhookPersonUniqueFieldType
 */
enum WebhookPersonUniqueFieldTypeEnum: string
{
    case APPLEBUSINESSCHAT = 'APPLE_BUSINESS_CHAT';
    case EMAIL = 'EMAIL';
    case EXTERNALID = 'EXTERNAL_ID';
    case FACEBOOK = 'FACEBOOK';
    case LINE = 'LINE';
    case PHONE = 'PHONE';
    case WHATSAPP = 'WHATSAPP';
}
