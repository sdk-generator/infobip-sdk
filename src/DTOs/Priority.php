<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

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
