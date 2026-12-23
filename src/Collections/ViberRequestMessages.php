<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ViberMessage;
use \TypedArray\TypedCollection;

final class ViberRequestMessages extends TypedCollection
{
    protected ViberMessage $type;
}
