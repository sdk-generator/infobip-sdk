<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\AgentResponse;
use \TypedArray\TypedCollection;

final class AgentResponseArray extends TypedCollection
{
    protected AgentResponse $type;
}
