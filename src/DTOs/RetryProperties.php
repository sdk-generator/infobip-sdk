<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class RetryProperties extends DTO
{
    public bool $retry;
}
