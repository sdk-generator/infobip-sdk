<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TimeWindow\Days;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TimeWindow extends DTO
{
    #[Required]
    public Days $days;

    public TimeWindowPoint $from;

    public TimeWindowPoint $to;
}
