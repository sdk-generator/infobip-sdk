<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PushConfigurationResponse;
use \TypedArray\TypedCollection;

final class PushConfigurationResponseArray extends TypedCollection
{
    protected PushConfigurationResponse $type;
}
