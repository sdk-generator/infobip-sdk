<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ExtractionWebhookData extends DTO
{
    public string $payload;
}
