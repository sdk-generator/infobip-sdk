<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class SmsFailoverDto extends DTO
{
    #[Required]
    public string $from;

    public RegionalDto $regional;

    #[Required]
    public string $text;

    #[Format('int32'), Range(min: 0)]
    public int $validityPeriod;
}
