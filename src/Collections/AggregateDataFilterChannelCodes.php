<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\ChannelCode;
use \TypedArray\TypedCollection;

final class AggregateDataFilterChannelCodes extends TypedCollection
{
    protected ChannelCode $type;
}
