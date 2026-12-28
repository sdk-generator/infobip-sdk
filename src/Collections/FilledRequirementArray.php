<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\FilledRequirement;
use \TypedArray\TypedCollection;

final class FilledRequirementArray extends TypedCollection
{
    protected FilledRequirement $type;
}
