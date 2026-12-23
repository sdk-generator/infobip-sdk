<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2AutoAssignmentAlgorithm;
use \SDKRuntime\Attributes\{Format, Length, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2QueueApiModel extends DTO
{
    public E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2AutoAssignmentAlgorithm $autoAssignmentAlgorithm;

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
