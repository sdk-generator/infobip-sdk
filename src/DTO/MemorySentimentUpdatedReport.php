<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Type6;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MemorySentimentUpdatedReport extends DTO
{
    #[Required]
    public string $timestamp;

    #[Required]
    public Type6 $type;

    public MemorySentimentUpdatedPayload $payload;
}
