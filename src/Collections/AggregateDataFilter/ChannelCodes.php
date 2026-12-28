<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\AggregateDataFilter;

use \InfobipSDK\Enums\ChannelCode;
use \TypedArray\TypedCollection;

final class ChannelCodes extends TypedCollection
{
    protected ChannelCode $type;
}
