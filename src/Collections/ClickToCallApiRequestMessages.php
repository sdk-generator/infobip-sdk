<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ClickToCallApiMessage;
use \TypedArray\TypedCollection;

final class ClickToCallApiRequestMessages extends TypedCollection
{
    protected ClickToCallApiMessage $type;
}
