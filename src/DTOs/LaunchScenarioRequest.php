<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LaunchScenarioRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class LaunchScenarioRequest extends DTO
{
    public string $bulkId;

    #[Required, Items(min: 1)]
    public LaunchScenarioRequestMessages $messages;
}
