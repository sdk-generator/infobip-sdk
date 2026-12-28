<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Webhooks\CallLinkStatusWebhook\Post;

enum EndpointType: string
{
    case PHONE = 'PHONE';
    case WEBRTC = 'WEBRTC';
}
