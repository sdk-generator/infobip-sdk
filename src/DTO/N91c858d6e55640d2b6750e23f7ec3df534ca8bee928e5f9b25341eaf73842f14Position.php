<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14Position extends DTO
{
    #[Required, Range(min: -90, max: 90)]
    public float $latitude;

    #[Required, Range(min: -180, max: 180)]
    public float $longitude;
}
