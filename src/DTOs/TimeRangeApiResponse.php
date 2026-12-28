<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TimeRangeApiResponse extends DTO
{
    #[Required]
    public string $from;

    #[Required]
    public string $to;
}
