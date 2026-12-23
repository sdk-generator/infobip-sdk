<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum Status2: string
{
    case BLOCKED = 'BLOCKED';
    case DEPRECATED = 'DEPRECATED';
    case DRAFT = 'DRAFT';
    case PUBLISHED = 'PUBLISHED';
    case THROTTLED = 'THROTTLED';
}
