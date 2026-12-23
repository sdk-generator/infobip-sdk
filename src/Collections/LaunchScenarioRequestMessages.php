<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\IvrMessage;
use \TypedArray\TypedCollection;

final class LaunchScenarioRequestMessages extends TypedCollection
{
    protected IvrMessage $type;
}
