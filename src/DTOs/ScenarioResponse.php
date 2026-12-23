<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ScenarioResponseScenarios;
use \SDKRuntime\Models\DTO;

final class ScenarioResponse extends DTO
{
    public ScenarioResponseScenarios $scenarios;
}
