<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Step;
use \TypedArray\TypedCollection;

final class ScenarioFlow extends TypedCollection
{
    protected Step $type;
}
