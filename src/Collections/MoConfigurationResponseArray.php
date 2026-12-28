<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MoConfigurationResponse;
use \TypedArray\TypedCollection;

final class MoConfigurationResponseArray extends TypedCollection
{
    protected MoConfigurationResponse $type;
}
