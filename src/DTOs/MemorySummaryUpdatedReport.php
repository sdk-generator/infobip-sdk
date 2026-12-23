<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Type10;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MemorySummaryUpdatedReport extends DTO
{
    #[Required]
    public string $timestamp;

    #[Required]
    public Type10 $type;

    public MemorySummaryUpdatedPayload $payload;
}
