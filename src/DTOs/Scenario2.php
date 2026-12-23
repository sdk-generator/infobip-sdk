<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Scenario2Flow;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class Scenario2 extends DTO
{
    public bool $default;

    public Scenario2Flow $flow;

    #[ResponseOnly]
    public int $key;

    public string $name;
}
