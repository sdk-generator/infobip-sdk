<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0UtilityTextParameter extends DTO
{
    #[Required, Length(min: 0, max: 2048)]
    public string $parameterName;

    #[Required, Length(min: 0, max: 2048)]
    public string $text;
}
