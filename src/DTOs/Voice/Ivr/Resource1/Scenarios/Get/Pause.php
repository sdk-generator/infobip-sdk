<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Voice\Ivr\Resource1\Scenarios\Get;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class Pause extends DTO
{
    #[Format('int32')]
    public int $actionId;

    #[Required, Range(min: 0, max: 5)]
    public float $pause;
}
