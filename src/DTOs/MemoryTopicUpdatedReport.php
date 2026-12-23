<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MemoryTopicUpdatedReportType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MemoryTopicUpdatedReport extends DTO
{
    #[Required]
    public string $timestamp;

    #[Required]
    public MemoryTopicUpdatedReportType $type;

    public MemoryTopicUpdatedPayload $payload;
}
