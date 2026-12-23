<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ImageHeaderApiDataFormat: string
{
    case DOCUMENT = 'DOCUMENT';
    case GIF = 'GIF';
    case IMAGE = 'IMAGE';
    case LOCATION = 'LOCATION';
    case TEXT = 'TEXT';
    case VIDEO = 'VIDEO';
}
