<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Range, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"allOf":[{"enum":["FRIDAY","MONDAY","SATURDAY","SUNDAY","THURSDAY","TUESDAY","WEDNESDAY"]}]}')]
final class N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fWorkingHoursApiResponseWorkWeek extends DTO
{
    public bool $enabled;

    #[Format('int32'), Range(min: 0, max: 1440)]
    public int $endTime;

    #[Format('int32'), Range(min: 0, max: 1440)]
    public int $startTime;
}
