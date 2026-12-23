<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum FreeFormRcsApiMtContentType: string
{
    case CARD = 'CARD';
    case CAROUSEL = 'CAROUSEL';
    case FILE = 'FILE';
    case TEXT = 'TEXT';
}
