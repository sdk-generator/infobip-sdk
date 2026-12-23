<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8Pause extends DTO
{
    #[Wire('action')]
    public const string ACTION = 'pause';

    #[Required, Range(min: 1, max: 5)]
    public float $duration;
}
