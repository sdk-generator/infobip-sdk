<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Webhooks\ReceiveOmniFailoverInboundMessages\Post\MoMessage;

enum Type: string
{
    case FILE = 'FILE';
    case TEXT = 'TEXT';
}
