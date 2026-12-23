<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Pause2 extends DTO
{
    #[Wire('action')]
    public const string ACTION = 'pause';

    #[Required, Range(min: 1, max: 5)]
    public float $duration;
}
