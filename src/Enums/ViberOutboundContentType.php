<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ViberOutboundContentType: string
{
    case CAROUSEL = 'CAROUSEL';
    case FILE = 'FILE';
    case IMAGE = 'IMAGE';
    case QUICKREPLY = 'QUICK_REPLY';
    case TEMPLATE = 'TEMPLATE';
    case TEXT = 'TEXT';
    case VIDEO = 'VIDEO';
}
