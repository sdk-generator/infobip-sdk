<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WorkingHoursApiResponseArray;
use \SDKRuntime\Models\DTO;

final class WorkingHoursResultPageApiResponse extends DTO
{
    public Pagination $pagination;

    public WorkingHoursApiResponseArray $workingHours;
}
