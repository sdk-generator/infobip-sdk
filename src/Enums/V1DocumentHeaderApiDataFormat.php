<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum V1DocumentHeaderApiDataFormat: string
{
    case DOCUMENT = 'DOCUMENT';
    case IMAGE = 'IMAGE';
    case LOCATION = 'LOCATION';
    case TEXT = 'TEXT';
    case VIDEO = 'VIDEO';
}
