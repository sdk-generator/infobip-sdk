<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59FailoverDestinationPair extends DTO
{
    #[Required]
    public string $failover;

    #[Required]
    public string $initial;
}
