<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RcsInboundContentType: string
{
    case FILE = 'FILE';
    case LOCATION = 'LOCATION';
    case SUGGESTION = 'SUGGESTION';
    case TEXT = 'TEXT';
}
