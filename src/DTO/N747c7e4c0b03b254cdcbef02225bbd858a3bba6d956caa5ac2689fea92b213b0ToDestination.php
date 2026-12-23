<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0ToDestination extends DTO
{
    #[Length(min: 0, max: 200)]
    public string $messageId;

    #[Required, Length(min: 1)]
    public string $to;
}
