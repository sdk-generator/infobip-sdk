<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fWorkingHoursApiResponseHolidays;
use \SDKRuntime\Attributes\{Required, ResponseOnly, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"holidays":{"uniqueItems":true}}}')]
final class N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fWorkingHoursApiResponse extends DTO
{
    public bool $closeConversations;

    public bool $enabled;

    public N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fWorkingHoursApiResponseHolidays $holidays;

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

    public N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fWorkingHoursApiResponseWorkWeek $workWeek;
}
