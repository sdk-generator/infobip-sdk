<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PushRequest;
use \TypedArray\TypedCollection;

final class PushRequestMultiMessages extends TypedCollection
{
    protected PushRequest $type;
}
