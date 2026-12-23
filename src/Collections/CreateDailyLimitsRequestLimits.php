<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CountryLimitRequest;
use \TypedArray\TypedCollection;

final class CreateDailyLimitsRequestLimits extends TypedCollection
{
    protected CountryLimitRequest $type;
}
