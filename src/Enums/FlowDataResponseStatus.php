<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum FlowDataResponseStatus: string
{
    case BLOCKED = 'BLOCKED';
    case DEPRECATED = 'DEPRECATED';
    case DRAFT = 'DRAFT';
    case PUBLISHED = 'PUBLISHED';
    case THROTTLED = 'THROTTLED';
}
