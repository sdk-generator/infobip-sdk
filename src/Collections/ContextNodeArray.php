<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ContextNode;
use \TypedArray\TypedCollection;

final class ContextNodeArray extends TypedCollection
{
    protected ContextNode $type;
}
