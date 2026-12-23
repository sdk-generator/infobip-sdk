<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N7916e19109f991cfe966f390ef0d36117967291fa90eff57d8c8cb768f38352eActivityType;
use \SDKRuntime\Models\DTO;

final class Dc38425c131b95e4c45181495294ce145519edf2a5db70e09ac8bc816d8bcebaUserActivityResponse extends DTO
{
    public N7916e19109f991cfe966f390ef0d36117967291fa90eff57d8c8cb768f38352eActivityType $activityType;

    public string $sessionId;

    public string $timestamp;
}
