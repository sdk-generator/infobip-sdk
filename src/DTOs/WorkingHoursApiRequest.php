<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\HolidaysApiModelArray;
use \SDKRuntime\Attributes\{Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class WorkingHoursApiRequest extends DTO
{
    public bool $closeConversations;

    public bool $enabled;

    public HolidaysApiModelArray $holidays;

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
    public WorkWeek $workWeek;
}
