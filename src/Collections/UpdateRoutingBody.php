<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CreateRuleApiRequest;
use \TypedArray\TypedCollection;

final class UpdateRoutingBody extends TypedCollection
{
    protected CreateRuleApiRequest $type;
}
