<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\PayloadConditionDto;
use \TypedArray\TypedCollection;

final class EventClauseDtoPayloadConditions extends TypedCollection
{
    protected PayloadConditionDto $type;
}
