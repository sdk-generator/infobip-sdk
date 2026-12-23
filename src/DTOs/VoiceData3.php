<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\TimeUnit2;
use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class VoiceData3 extends DTO
{
    #[RequestOnly]
    public string $language;

    #[RequestOnly]
    public string $text;

    #[RequestOnly, Format('int32')]
    public int $validityPeriod;

    #[RequestOnly]
    public TimeUnit2 $validityPeriodTimeUnit;
}
