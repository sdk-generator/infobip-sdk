<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum TransliterationCode: string
{
    case ALL = 'ALL';
    case BALTIC = 'BALTIC';
    case BULGARIANCYRILLIC = 'BULGARIAN_CYRILLIC';
    case CENTRALEUROPEAN = 'CENTRAL_EUROPEAN';
    case COLOMBIAN = 'COLOMBIAN';
    case CYRILLIC = 'CYRILLIC';
    case GREEK = 'GREEK';
    case NONE = 'NONE';
    case NONUNICODE = 'NON_UNICODE';
    case PORTUGUESE = 'PORTUGUESE';
    case SERBIANCYRILLIC = 'SERBIAN_CYRILLIC';
    case TURKISH = 'TURKISH';
}
