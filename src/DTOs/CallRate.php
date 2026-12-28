<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CallRate\TimeUnit;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class CallRate extends DTO
{
    #[Format('int32')]
    public int $maxCalls;

    public TimeUnit $timeUnit;
}
