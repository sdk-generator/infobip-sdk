<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AutoAssignmentAlgorithm;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class UpdateQueueApiRequest extends DTO
{
    public AutoAssignmentAlgorithm $autoAssignmentAlgorithm;

    public string $externalId;

    public bool $isAutoAssignmentEnabled;

    public bool $isAutoAssignmentOutsideOfWorkingHoursEnabled;

    public bool $isRestricted;

    public bool $isStickyAutoAssignmentEnabled;

    #[Length(min: 0, max: 255)]
    public string $name;

    public int $stickyAgentTimeoutDays;

    public string $workingHoursId;
}
