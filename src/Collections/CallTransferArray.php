<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CallTransfer;
use \TypedArray\TypedCollection;

final class CallTransferArray extends TypedCollection
{
    protected CallTransfer $type;
}
