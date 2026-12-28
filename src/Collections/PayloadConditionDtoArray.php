<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PayloadConditionDto;
use \TypedArray\TypedCollection;

final class PayloadConditionDtoArray extends TypedCollection
{
    protected PayloadConditionDto $type;
}
