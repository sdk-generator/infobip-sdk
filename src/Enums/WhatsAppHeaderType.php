<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum WhatsAppHeaderType: string
{
    case DOCUMENT = 'DOCUMENT';
    case IMAGE = 'IMAGE';
    case TEXT = 'TEXT';
    case VIDEO = 'VIDEO';
}
