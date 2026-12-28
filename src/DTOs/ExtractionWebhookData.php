<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ExtractionWebhookData extends DTO
{
    public string $payload;
}
