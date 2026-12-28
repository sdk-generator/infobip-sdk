<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Omni\Resource1\Scenarios\Get;

use \InfobipSDK\Collections\StepArray;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class Scenario extends DTO
{
    public bool $default;

    public StepArray $flow;

    #[ResponseOnly]
    public int $key;

    public string $name;
}
