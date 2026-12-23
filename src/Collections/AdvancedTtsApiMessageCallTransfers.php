<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CallTransfer;
use \TypedArray\TypedCollection;

final class AdvancedTtsApiMessageCallTransfers extends TypedCollection
{
    protected CallTransfer $type;
}
