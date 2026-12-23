<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ViberInboundMessageContentType: string
{
    case FILE = 'FILE';
    case TEXT = 'TEXT';
}
