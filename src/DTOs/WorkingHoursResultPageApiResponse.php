<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WorkingHoursResultPageApiResponseWorkingHours;
use \SDKRuntime\Models\DTO;

final class WorkingHoursResultPageApiResponse extends DTO
{
    public Pagination $pagination;

    public WorkingHoursResultPageApiResponseWorkingHours $workingHours;
}
