<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ActionsResponse;

use \InfobipSDK\DTOs\ActionsResponse\ActionResponse;
use \TypedArray\TypedCollection;

final class ActionResponseArray extends TypedCollection
{
    protected ActionResponse $type;
}
