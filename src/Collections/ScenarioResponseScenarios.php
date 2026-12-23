<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ScenarioDescription;
use \TypedArray\TypedCollection;

final class ScenarioResponseScenarios extends TypedCollection
{
    protected ScenarioDescription $type;
}
