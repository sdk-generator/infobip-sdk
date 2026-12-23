<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\FactPayload;
use \TypedArray\TypedCollection;

final class MemoryFactsUpdatedPayloadFacts extends TypedCollection
{
    protected FactPayload $type;
}
