<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum FacebookBodyContentType: string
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
