<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ContextNode;
use \TypedArray\TypedCollection;

final class RetrieveContextApiResponseContexts extends TypedCollection
{
    protected ContextNode $type;
}
