<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AllowedTimeWindowDays;
use \SDKRuntime\Models\DTO;

final class AllowedTimeWindow extends DTO
{
    public AllowedTimeWindowDays $days;

    public AllowedTimeFrom $from;

    public AllowedTimeTo $to;
}
