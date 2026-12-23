<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum InstagramDmOutboundContentType: string
{
    case CAROUSEL = 'CAROUSEL';
    case IMAGE = 'IMAGE';
    case RICHCARD = 'RICH_CARD';
    case TEXT = 'TEXT';
}
