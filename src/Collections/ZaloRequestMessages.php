<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ZaloMessage;
use \TypedArray\TypedCollection;

final class ZaloRequestMessages extends TypedCollection
{
    protected ZaloMessage $type;
}
