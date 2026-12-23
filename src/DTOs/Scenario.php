<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ScenarioFlow;
use \SDKRuntime\Models\DTO;

final class Scenario extends DTO
{
    public bool $default;

    public ScenarioFlow $flow;

    public string $name;
}
