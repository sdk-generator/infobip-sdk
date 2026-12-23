<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class TestingStartResponse extends DTO
{
    public string $sender;

    public int $testId;
}
