<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\WorkingHoursApiResponse;
use \TypedArray\TypedCollection;

final class WorkingHoursResultPageApiResponseWorkingHours extends TypedCollection
{
    protected WorkingHoursApiResponse $type;
}
