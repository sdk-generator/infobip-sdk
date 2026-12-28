<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MemoryFactsUpdatedReportType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MemorySentimentUpdatedReport extends DTO
{
    #[Required]
    public string $timestamp;

    #[Required]
    public MemoryFactsUpdatedReportType $type;

    #[Required]
    public MemorySentimentUpdatedPayload $payload;
}
