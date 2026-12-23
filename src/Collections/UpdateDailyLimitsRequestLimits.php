<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CountryLimitRequest;
use \TypedArray\TypedCollection;

final class UpdateDailyLimitsRequestLimits extends TypedCollection
{
    protected CountryLimitRequest $type;
}
