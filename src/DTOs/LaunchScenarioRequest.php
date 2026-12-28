<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\IvrMessageArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LaunchScenarioRequest extends DTO
{
    public string $bulkId;

    #[Required, Length(min: 1)]
    public IvrMessageArray $messages;
}
