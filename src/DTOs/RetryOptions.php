<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class RetryOptions extends DTO
{
    #[Format('int32')]
    public int $maxAttempts;

    #[Format('int32')]
    public int $maxWaitPeriod;

    #[Format('int32')]
    public int $minWaitPeriod;
}
