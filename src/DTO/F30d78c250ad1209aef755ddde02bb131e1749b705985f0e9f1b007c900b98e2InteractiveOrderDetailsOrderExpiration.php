<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InteractiveOrderDetailsOrderExpiration extends DTO
{
    #[Required, Length(min: 0, max: 120)]
    public string $description;

    #[Required, Range(min: 360)]
    public int $expirationSeconds;
}
