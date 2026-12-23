<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeSmsFailoverDto extends DTO
{
    #[Required]
    public string $from;

    public C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeRegionalDto $regional;

    #[Required]
    public string $text;

    #[Format('int32'), Range(min: 0)]
    public int $validityPeriod;
}
