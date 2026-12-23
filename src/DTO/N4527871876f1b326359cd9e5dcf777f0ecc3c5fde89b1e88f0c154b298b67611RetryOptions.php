<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611RetryOptions extends DTO
{
    #[Format('int32')]
    public int $maxAttempts;

    #[Format('int32')]
    public int $maxWaitPeriod;

    #[Format('int32')]
    public int $minWaitPeriod;
}
