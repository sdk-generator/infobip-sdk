<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TriggerApiResponse;
use \TypedArray\TypedCollection;

final class TriggerApiResultPageItems extends TypedCollection
{
    protected TriggerApiResponse $type;
}
