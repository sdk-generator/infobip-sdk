<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ContextNode;
use \TypedArray\TypedCollection;

final class RetrieveContextApiResponseContexts extends TypedCollection
{
    protected ContextNode $type;
}
