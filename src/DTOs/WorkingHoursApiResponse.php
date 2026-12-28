<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\HolidaysApiModelArray;
use \SDKRuntime\Attributes\{Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class WorkingHoursApiResponse extends DTO
{
    public bool $closeConversations;

    public bool $enabled;

    public HolidaysApiModelArray $holidays;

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

    public WorkWeek $workWeek;
}
