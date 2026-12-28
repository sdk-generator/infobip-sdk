<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\CallLinkStatusWebhook\Endpoint;

enum EndpointType: string
{
    case PHONE = 'PHONE';
    case WEBRTC = 'WEBRTC';
}
