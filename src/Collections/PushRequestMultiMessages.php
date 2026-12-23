<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\PushRequest;
use \TypedArray\TypedCollection;

final class PushRequestMultiMessages extends TypedCollection
{
    protected PushRequest $type;
}
