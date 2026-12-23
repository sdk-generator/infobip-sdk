<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\PushUnificationMessage;
use \TypedArray\TypedCollection;

final class PushUnificationRequestMessages extends TypedCollection
{
    protected PushUnificationMessage $type;
}
