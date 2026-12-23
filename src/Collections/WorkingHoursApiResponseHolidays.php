<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\HolidaysApiModel;
use \TypedArray\TypedCollection;

final class WorkingHoursApiResponseHolidays extends TypedCollection
{
    protected HolidaysApiModel $type;
}
