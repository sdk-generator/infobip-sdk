<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TriggerApiResponse;
use \TypedArray\TypedCollection;

final class TriggerApiResponseArray extends TypedCollection
{
    protected TriggerApiResponse $type;
}
