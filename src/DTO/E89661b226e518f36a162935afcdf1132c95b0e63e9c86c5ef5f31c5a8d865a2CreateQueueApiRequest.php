<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2CreateQueueApiRequest extends DTO
{
    public string $externalId;

    public bool $isAutoAssignmentEnabled;

    #[Required, Length(min: 0, max: 255)]
    public string $name;

    public string $workingHoursId;
}
