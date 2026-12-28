<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveNumberMaskingTarget\Post;

use \SDKRuntime\Models\DTO;

final class WebhookCallbackRequest extends DTO
{
    public string $correlationId;

    public bool $dtmfCaptured;

    public string $from;

    public string $nmCorrelationId;

    public string $to;
}
