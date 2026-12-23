<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fWorkingHoursApiRequestHolidays;
use \SDKRuntime\Attributes\{Length, Required, ResponseOnly, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"holidays":{"uniqueItems":true}}}')]
final class N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fWorkingHoursApiRequest extends DTO
{
    public bool $closeConversations;

    public bool $enabled;

    public N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fWorkingHoursApiRequestHolidays $holidays;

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
    public N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fDailyWorkingHoursApiModel $workWeek;
}
