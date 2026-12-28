<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CallsConfigurationResponse;
use \TypedArray\TypedCollection;

final class CallsConfigurationResponseArray extends TypedCollection
{
    protected CallsConfigurationResponse $type;
}
