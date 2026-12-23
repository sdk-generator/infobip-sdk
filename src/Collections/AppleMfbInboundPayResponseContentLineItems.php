<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\LineItem;
use \TypedArray\TypedCollection;

final class AppleMfbInboundPayResponseContentLineItems extends TypedCollection
{
    protected LineItem $type;
}
