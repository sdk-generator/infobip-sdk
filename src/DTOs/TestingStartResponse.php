<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class TestingStartResponse extends DTO
{
    public string $sender;

    public int $testId;
}
