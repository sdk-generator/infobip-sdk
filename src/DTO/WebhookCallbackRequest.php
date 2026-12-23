<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class WebhookCallbackRequest extends DTO
{
    public string $correlationId;

    public bool $dtmfCaptured;

    public string $from;

    public string $nmCorrelationId;

    public string $to;
}
