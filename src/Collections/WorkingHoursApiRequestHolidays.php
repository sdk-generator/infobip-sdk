<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\HolidaysApiModel;
use \TypedArray\TypedCollection;

final class WorkingHoursApiRequestHolidays extends TypedCollection
{
    protected HolidaysApiModel $type;
}
