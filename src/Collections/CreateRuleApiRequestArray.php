<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CreateRuleApiRequest;
use \TypedArray\TypedCollection;

final class CreateRuleApiRequestArray extends TypedCollection
{
    protected CreateRuleApiRequest $type;
}
