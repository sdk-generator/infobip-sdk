<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\WorkingHoursApiResponseHolidays;
use \SDKRuntime\Attributes\{Required, ResponseOnly, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"holidays":{"uniqueItems":true}}}')]
final class WorkingHoursApiResponse extends DTO
{
    public bool $closeConversations;

    public bool $enabled;

    public WorkingHoursApiResponseHolidays $holidays;

    #[ResponseOnly]
    public string $id;

    public bool $isDefault;

    #[Required]
    public string $message;

    #[Required]
    public string $name;

    public bool $sendAwayMessageEveryOOWHPeriod;

    #[Required]
    public string $timezone;

    public WorkingHoursApiResponseWorkWeek $workWeek;
}
