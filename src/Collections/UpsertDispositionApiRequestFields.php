<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\UpsertDispositionFieldApiRequest;
use \TypedArray\TypedCollection;

final class UpsertDispositionApiRequestFields extends TypedCollection
{
    protected UpsertDispositionFieldApiRequest $type;
}
