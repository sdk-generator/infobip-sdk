<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Omni\Resource1\Scenarios\Get\ScenarioArray;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class ScenariosResponse extends DTO
{
    #[ResponseOnly]
    public ScenarioArray $scenarios;
}
