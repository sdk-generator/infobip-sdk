<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ConfigurationResponse;
use \TypedArray\TypedCollection;

final class ConfigurationResponseArray extends TypedCollection
{
    protected ConfigurationResponse $type;
}
