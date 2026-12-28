<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Omni\Resource1\Scenarios\Post;

use \InfobipSDK\Collections\StepArray;
use \SDKRuntime\Models\DTO;

final class CreateOrUpdateScenarioRequest extends DTO
{
    public bool $default;

    public StepArray $flow;

    public string $name;
}
