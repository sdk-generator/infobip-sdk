<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\NumberRegistration\Resource1\Campaigns\Priorities\Get;

use \InfobipSDK\DTOs\PriorityTimeData;
use \InfobipSDK\Enums\PriorityType;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class Priority extends DTO
{
    #[Format('int32')]
    public int $dailySubmitLimit;

    public string $priorityId;

    public PriorityType $priorityType;

    public PriorityTimeData $reviewTime;
}
