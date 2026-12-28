<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\TimeBucket;
use \SDKRuntime\Models\DTO;

final class TimeSpan extends DTO
{
    public TimeBucket $from;

    public TimeBucket $to;
}
