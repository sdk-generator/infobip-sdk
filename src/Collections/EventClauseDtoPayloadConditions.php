<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PayloadConditionDto;
use \TypedArray\TypedCollection;

final class EventClauseDtoPayloadConditions extends TypedCollection
{
    protected PayloadConditionDto $type;
}
