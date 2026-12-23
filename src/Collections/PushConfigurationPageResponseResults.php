<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\PushConfigurationResponse;
use \TypedArray\TypedCollection;

final class PushConfigurationPageResponseResults extends TypedCollection
{
    protected PushConfigurationResponse $type;
}
