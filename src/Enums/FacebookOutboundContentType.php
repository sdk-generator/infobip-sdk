<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum FacebookOutboundContentType: string
{
    case AUDIO = 'AUDIO';
    case COMMENT = 'COMMENT';
    case DOCUMENT = 'DOCUMENT';
    case IMAGE = 'IMAGE';
    case LOCATION = 'LOCATION';
    case MARKETINGMESSAGE = 'MARKETING_MESSAGE';
    case OPTINFOLLOWUP = 'OPT_IN_FOLLOWUP';
    case POST = 'POST';
    case SENDERACTION = 'SENDER_ACTION';
    case TEMPLATE = 'TEMPLATE';
    case TEXT = 'TEXT';
    case UTILITY = 'UTILITY';
    case VIDEO = 'VIDEO';
}
