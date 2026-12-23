<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\WorkingHoursApiRequestHolidays;
use \SDKRuntime\Attributes\{Length, Required, ResponseOnly, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"holidays":{"uniqueItems":true}}}')]
final class WorkingHoursApiRequest extends DTO
{
    public bool $closeConversations;

    public bool $enabled;

    public WorkingHoursApiRequestHolidays $holidays;

    #[ResponseOnly]
    public string $id;

    public bool $isDefault;

    #[Required, Length(min: 0, max: 4000)]
    public string $message;

    #[Required, Length(min: 0, max: 255)]
    public string $name;

    public bool $sendAwayMessageEveryOOWHPeriod;

    #[Required, Length(min: 1)]
    public string $timezone;

    #[Required]
    public DailyWorkingHoursApiModel $workWeek;
}
