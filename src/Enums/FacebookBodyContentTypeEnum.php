<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - 747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0.FacebookBodyContentType
 */
enum FacebookBodyContentTypeEnum: string
{
    case AUDIO = 'AUDIO';
    case DOCUMENT = 'DOCUMENT';
    case IMAGE = 'IMAGE';
    case LOCATION = 'LOCATION';
    case SENDERACTION = 'SENDER_ACTION';
    case TEMPLATE = 'TEMPLATE';
    case TEXT = 'TEXT';
    case VIDEO = 'VIDEO';
}
