<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AutoAssignmentAlgorithm;
use \SDKRuntime\Attributes\{Format, Length, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class QueueApiModel extends DTO
{
    public AutoAssignmentAlgorithm $autoAssignmentAlgorithm;

    #[ResponseOnly]
    public string $createdAt;

    public string $deletedAt;

    #[Format('int32')]
    public int $enabledAgentsCount;

    #[Format('int32')]
    public int $enabledRoutesCount;

    public string $externalId;

    #[ResponseOnly]
    public string $id;

    public bool $isAutoAssignmentEnabled;

    public bool $isAutoAssignmentOutsideOfWorkingHoursEnabled;

    public bool $isPrivate;

    public bool $isRestricted;

    public bool $isStickyAutoAssignmentEnabled;

    #[Length(min: 0, max: 255)]
    public string $name;

    public int $stickyAgentTimeoutDays;

    #[ResponseOnly]
    public string $updatedAt;

    public string $workingHoursId;
}
