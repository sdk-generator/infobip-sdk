<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\Step;
use \TypedArray\TypedCollection;

final class ScenarioFlow extends TypedCollection
{
    protected Step $type;
}
