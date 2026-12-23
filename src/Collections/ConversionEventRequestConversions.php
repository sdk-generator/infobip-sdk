<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ConversionEventModel;
use \TypedArray\TypedCollection;

final class ConversionEventRequestConversions extends TypedCollection
{
    protected ConversionEventModel $type;
}
