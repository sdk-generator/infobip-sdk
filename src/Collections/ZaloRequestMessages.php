<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ZaloMessage;
use \TypedArray\TypedCollection;

final class ZaloRequestMessages extends TypedCollection
{
    protected ZaloMessage $type;
}
