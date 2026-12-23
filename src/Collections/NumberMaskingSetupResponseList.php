<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\NumberMaskingSetupResponse;
use \TypedArray\TypedCollection;

final class NumberMaskingSetupResponseList extends TypedCollection
{
    protected NumberMaskingSetupResponse $type;
}
