<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RuleApiResponse;
use \TypedArray\TypedCollection;

final class RoutingRulesResultPageRoutes extends TypedCollection
{
    protected RuleApiResponse $type;
}
