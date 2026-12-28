<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AllowedTimeWindow\Days;
use \SDKRuntime\Models\DTO;

final class AllowedTimeWindow extends DTO
{
    public Days $days;

    public AllowedTimeFrom $from;

    public AllowedTimeTo $to;
}
