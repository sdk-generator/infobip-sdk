<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WorkWeek extends DTO
{
    #[Required]
    public DailyWorkingHoursApiModel $FRIDAY;

    #[Required]
    public DailyWorkingHoursApiModel $MONDAY;

    #[Required]
    public DailyWorkingHoursApiModel $SATURDAY;

    #[Required]
    public DailyWorkingHoursApiModel $SUNDAY;

    #[Required]
    public DailyWorkingHoursApiModel $THURSDAY;

    #[Required]
    public DailyWorkingHoursApiModel $TUESDAY;

    #[Required]
    public DailyWorkingHoursApiModel $WEDNESDAY;
}
