<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class AcceptableHours extends DTO
{
    public TimeOfDay $end;

    public TimeOfDay $start;
}
