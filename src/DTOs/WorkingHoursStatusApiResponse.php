<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\WorkingHoursStatus;
use \SDKRuntime\Models\DTO;

final class WorkingHoursStatusApiResponse extends DTO
{
    public WorkingHoursStatus $status;
}
