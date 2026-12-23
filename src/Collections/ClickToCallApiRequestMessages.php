<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ClickToCallApiMessage;
use \TypedArray\TypedCollection;

final class ClickToCallApiRequestMessages extends TypedCollection
{
    protected ClickToCallApiMessage $type;
}
