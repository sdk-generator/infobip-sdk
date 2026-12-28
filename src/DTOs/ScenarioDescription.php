<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ScenarioDescription extends DTO
{
    public string $applicationType;

    public string $description;

    public string $name;
}
