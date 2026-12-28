<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class DailyWorkingHoursApiModel extends DTO
{
    #[Required]
    public bool $enabled;

    #[Required, Format('int32'), Range(min: 0, max: 1440)]
    public int $endTime;

    #[Required, Format('int32'), Range(min: 0, max: 1440)]
    public int $startTime;
}
