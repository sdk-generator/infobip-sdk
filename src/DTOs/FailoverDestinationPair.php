<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FailoverDestinationPair extends DTO
{
    #[Required]
    public string $failover;

    #[Required]
    public string $initial;
}
