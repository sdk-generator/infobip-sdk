<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\FactPayload;
use \TypedArray\TypedCollection;

final class MemoryFactsUpdatedPayloadFacts extends TypedCollection
{
    protected FactPayload $type;
}
