<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Webhooks\CallLinkStatusWebhook\Post;

enum HangupSource: string
{
    case API = 'API';
    case CALLEE = 'CALLEE';
    case CALLER = 'CALLER';
    case PLATFORM = 'PLATFORM';
}
