<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RcsOutboundMessageContentType: string
{
    case CARD = 'CARD';
    case CAROUSEL = 'CAROUSEL';
    case FILE = 'FILE';
    case PROVIDERTEMPLATE = 'PROVIDER_TEMPLATE';
    case TEXT = 'TEXT';
}
