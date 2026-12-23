<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TimeWindowDays;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TimeWindow extends DTO
{
    #[Required]
    public TimeWindowDays $days;

    public TimeWindowPoint $from;

    public TimeWindowPoint $to;
}
