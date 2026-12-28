<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\UpsertDispositionFieldApiRequest;
use \TypedArray\TypedCollection;

final class UpsertDispositionFieldApiRequestArray extends TypedCollection
{
    protected UpsertDispositionFieldApiRequest $type;
}
