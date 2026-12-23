<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateQueueApiRequest extends DTO
{
    public string $externalId;

    public bool $isAutoAssignmentEnabled;

    #[Required, Length(min: 0, max: 255)]
    public string $name;

    public string $workingHoursId;
}
