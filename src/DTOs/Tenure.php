<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Tenure extends DTO
{
    public ?string $firstSeen;

    public ?string $lastSeen;
}
