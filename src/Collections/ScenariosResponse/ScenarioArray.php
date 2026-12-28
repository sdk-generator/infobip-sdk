<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ScenariosResponse;

use \InfobipSDK\DTOs\ScenariosResponse\Scenario;
use \TypedArray\TypedCollection;

final class ScenarioArray extends TypedCollection
{
    protected Scenario $type;
}
