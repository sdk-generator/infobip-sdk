<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CountryLimitRequest;
use \TypedArray\TypedCollection;

final class CreateDailyLimitsRequestLimits extends TypedCollection
{
    protected CountryLimitRequest $type;
}
