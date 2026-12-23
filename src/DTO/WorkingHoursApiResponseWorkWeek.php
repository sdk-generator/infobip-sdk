<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Range, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"allOf":[{"enum":["FRIDAY","MONDAY","SATURDAY","SUNDAY","THURSDAY","TUESDAY","WEDNESDAY"]}]}')]
final class WorkingHoursApiResponseWorkWeek extends DTO
{
    public bool $enabled;

    #[Format('int32'), Range(min: 0, max: 1440)]
    public int $endTime;

    #[Format('int32'), Range(min: 0, max: 1440)]
    public int $startTime;
}
